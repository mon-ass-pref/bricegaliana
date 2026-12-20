<?php
/**
 * Plugin Name: Galiana — Formulaire de contact
 * Description: Envoie les demandes du bloc HTML Galiana à contact@galianab.fr, avec l’adresse du client en Reply-To.
 * Version: 1.0.0
 * Author: K. Lopez
 * Requires at least: 6.0
 * Requires PHP: 7.4
 */

defined('ABSPATH') || exit;

final class GBR_Contact {
    private const RECIPIENT = 'contact@galianab.fr';
    private const PROJECTS = ['Salle de bains', 'Cuisine', 'Rénovation complète', 'Aménagement extérieur', 'Travaux de finition', 'Autre projet'];

    public static function boot() {
        add_action('rest_api_init', [self::class, 'routes']);
        add_action('wp_head', [self::class, 'config'], 5);
    }

    public static function config() {
        $config = [
            'tokenUrl' => rest_url('galiana/v1/contact-token'),
            'submitUrl' => rest_url('galiana/v1/contact'),
        ];
        echo '<script id="galiana-contact-settings">window.GALIANA_CONTACT=' . wp_json_encode($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . ';</script>';
    }

    public static function routes() {
        register_rest_route('galiana/v1', '/contact-token', [
            'methods' => 'GET', 'callback' => [self::class, 'token'], 'permission_callback' => '__return_true',
        ]);
        register_rest_route('galiana/v1', '/contact', [
            'methods' => 'POST', 'callback' => [self::class, 'send'], 'permission_callback' => [self::class, 'same_origin'],
        ]);
    }

    private static function origin($url) {
        $parts = wp_parse_url($url);
        if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) return '';
        $scheme = strtolower($parts['scheme']);
        $port = isset($parts['port']) ? (int) $parts['port'] : ($scheme === 'https' ? 443 : 80);
        return $scheme . '://' . strtolower($parts['host']) . ':' . $port;
    }

    public static function same_origin($request) {
        $source = $request->get_header('origin');
        if (!$source) $source = $request->get_header('referer');
        $allowed = [self::origin(home_url('/')), self::origin(site_url('/'))];
        if (!$source || !in_array(self::origin($source), $allowed, true)) {
            return self::error('gbr_origin', 'Cette demande doit être envoyée depuis le formulaire du site.', 403);
        }
        return true;
    }

    public static function token() {
        $issued = time();
        return new WP_REST_Response(['nonce' => wp_create_nonce('gbr-contact-' . $issued), 'issued' => $issued], 200, [
            'Cache-Control' => 'no-store, private, max-age=0',
        ]);
    }

    private static function error($code, $message, $status) {
        return new WP_Error($code, $message, ['status' => $status]);
    }

    private static function limited($key, $maximum, $ttl) {
        $state = get_transient($key);
        $now = time();
        if (!is_array($state) || empty($state['until']) || $state['until'] <= $now) {
            $state = ['count' => 0, 'until' => $now + $ttl];
        }
        if ($state['count'] >= $maximum) return true;
        $state['count']++;
        set_transient($key, $state, max(1, $state['until'] - $now));
        return false;
    }

    public static function send($request) {
        if (strlen($request->get_body()) > 24000) return self::error('gbr_size', 'Le message est trop long.', 413);
        $data = $request->get_json_params();
        if (!is_array($data)) return self::error('gbr_data', 'Les informations du formulaire sont invalides.', 400);
        foreach (['name', 'email', 'phone', 'city', 'project', 'message', 'website', 'nonce', 'request_id'] as $field) {
            if (isset($data[$field]) && !is_string($data[$field])) return self::error('gbr_data', 'Les informations du formulaire sont invalides.', 400);
        }
        $issued = isset($data['issued']) && is_numeric($data['issued']) ? (int) $data['issued'] : 0;
        $nonce = isset($data['nonce']) ? $data['nonce'] : '';
        if ($issued > time() || $issued < time() - HOUR_IN_SECONDS || !wp_verify_nonce($nonce, 'gbr-contact-' . $issued)) {
            return self::error('gbr_expired', 'Le formulaire a expiré. Cliquez à nouveau sur Envoyer pour réessayer.', 403);
        }
        if (!empty($data['website']) || time() - $issued < 2) {
            return self::error('gbr_check', 'Merci de patienter quelques secondes, puis de réessayer.', 400);
        }
        $id = isset($data['request_id']) ? $data['request_id'] : '';
        if (!preg_match('/\A[A-Za-z0-9-]{16,80}\z/', $id)) return self::error('gbr_data', 'La demande est invalide. Rechargez la page et réessayez.', 400);
        $name = sanitize_text_field($data['name'] ?? '');
        $raw_email = trim($data['email'] ?? '');
        $email = sanitize_email($raw_email);
        $phone = sanitize_text_field($data['phone'] ?? '');
        $city = sanitize_text_field($data['city'] ?? '');
        $project = sanitize_text_field($data['project'] ?? '');
        $message = sanitize_textarea_field($data['message'] ?? '');
        if (strlen($name) < 2 || strlen($name) > 400 || strlen($city) < 1 || strlen($city) > 400 || strlen($phone) > 120 || strlen($message) < 10 || strlen($message) > 20000 || !in_array($project, self::PROJECTS, true)) {
            return self::error('gbr_fields', 'Vérifiez votre nom, la ville du chantier, le type de projet et la description.', 422);
        }
        if (!$email || !is_email($email) || $email !== $raw_email || strlen($email) > 254 || preg_match('/[\r\n]/', $raw_email)) {
            return self::error('gbr_email', 'Indiquez une adresse e-mail valide pour que je puisse vous répondre.', 422);
        }
        // A short-lived fingerprint prevents a repeated POST after a lost response from sending the same request twice.
        $fingerprint = wp_hash(wp_json_encode([$id, $name, $email, $phone, $city, $project, $message]), 'nonce');
        $done_key = 'gbr_done_' . $fingerprint;
        if (get_transient($done_key)) return new WP_REST_Response(['success' => true], 200, ['Cache-Control' => 'no-store']);
        $remote = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : 'unknown';
        if (self::limited('gbr_rate_' . wp_hash($remote, 'nonce'), 5, 15 * MINUTE_IN_SECONDS) || self::limited('gbr_total', 50, HOUR_IN_SECONDS)) {
            return self::error('gbr_limit', 'Trop de tentatives rapprochées. Réessayez plus tard ou contactez-moi directement.', 429);
        }
        $body = "NOUVELLE DEMANDE DE DEVIS — GALIANA BRICE\n\n"
            . "Nom : $name\nE-mail : $email\nTéléphone : " . ($phone ?: 'Non renseigné')
            . "\nVille du chantier : $city\nProjet : $project\n\nDESCRIPTION DU PROJET\n$message\n\n"
            . "Pour répondre au client, utilisez le bouton Répondre de votre messagerie.\n";
        $headers = [
            'Content-Type: text/plain; charset=UTF-8',
            'From: Galiana Brice <' . self::RECIPIENT . '>',
            'Reply-To: ' . $email,
        ];
        // Recipient and From are fixed server-side. No email or automatic acknowledgement is sent to the visitor.
        $sent = wp_mail(self::RECIPIENT, '[Galiana Brice] Nouvelle demande de devis', $body, $headers);
        if (!$sent) return self::error('gbr_mail', 'L’envoi n’a pas abouti. Réessayez ou contactez-moi au 06 21 10 26 76.', 503);
        set_transient($done_key, 1, HOUR_IN_SECONDS);
        return new WP_REST_Response(['success' => true], 200, ['Cache-Control' => 'no-store']);
    }
}

GBR_Contact::boot();
