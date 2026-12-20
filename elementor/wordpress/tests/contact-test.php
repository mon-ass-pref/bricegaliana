<?php
// Isolated functional tests. wp_mail is a recorder: no real email is sent.
define('ABSPATH', __DIR__);
define('HOUR_IN_SECONDS', 3600);
define('MINUTE_IN_SECONDS', 60);
$transients = [];
$mails = [];
$mail_success = true;
function add_action(...$args) {}
function home_url($path) { return 'https://galianab.fr' . $path; }
function site_url($path) { return 'https://galianab.fr' . $path; }
function wp_parse_url($url) { return parse_url($url); }
function wp_create_nonce($action) { return 'test-' . $action; }
function wp_verify_nonce($nonce, $action) { return $nonce === wp_create_nonce($action); }
function sanitize_text_field($value) { return trim(strip_tags(str_replace(["\r", "\n"], ' ', $value))); }
function sanitize_textarea_field($value) { return trim(strip_tags($value)); }
function sanitize_email($value) { return filter_var($value, FILTER_SANITIZE_EMAIL); }
function is_email($value) { return filter_var($value, FILTER_VALIDATE_EMAIL); }
function wp_unslash($value) { return stripslashes($value); }
function wp_hash($value, $scheme) { return hash('sha256', $value); }
function wp_json_encode($value, $options = 0) { return json_encode($value, $options); }
function get_transient($key) { global $transients; return $transients[$key] ?? false; }
function set_transient($key, $value, $ttl) { global $transients; $transients[$key] = $value; return true; }
function wp_mail($to, $subject, $body, $headers) { global $mails, $mail_success; $mails[] = compact('to', 'subject', 'body', 'headers'); return $mail_success; }
class WP_Error {
    public $code; public $message; public $data;
    public function __construct($code, $message, $data) { $this->code=$code; $this->message=$message; $this->data=$data; }
}
class WP_REST_Response {
    public $data; public $status; public $headers;
    public function __construct($data, $status=200, $headers=[]) { $this->data=$data; $this->status=$status; $this->headers=$headers; }
}
class Request {
    public $data; public $origin;
    public function __construct($data, $origin='https://galianab.fr') { $this->data=$data; $this->origin=$origin; }
    public function get_body() { return json_encode($this->data); }
    public function get_json_params() { return $this->data; }
    public function get_header($header) { return $header === 'origin' ? $this->origin : ''; }
}
function check($condition, $message) { if (!$condition) throw new Exception($message); }
function reset_state() { global $transients, $mails, $mail_success; $transients=[]; $mails=[]; $mail_success=true; }
function payload() {
    $issued=time()-10;
    return ['name'=>'Client Test', 'email'=>'client@example.org', 'phone'=>'0600000000', 'city'=>'Coursan', 'project'=>'Cuisine', 'message'=>'Je souhaite rénover ma cuisine.', 'website'=>'', 'issued'=>$issued, 'nonce'=>wp_create_nonce('gbr-contact-'.$issued), 'request_id'=>'test-request-123456789'];
}
require __DIR__ . '/../galiana-contact/galiana-contact.php';
$_SERVER['REMOTE_ADDR']='192.0.2.1';
check(GBR_Contact::same_origin(new Request([]))===true, 'Same origin should be accepted');
check(GBR_Contact::same_origin(new Request([], 'https://other.example')) instanceof WP_Error, 'Foreign origin must be refused');
reset_state();
$data=payload();$data['recipient']='other@example.org';
$response=GBR_Contact::send(new Request($data));
check($response instanceof WP_REST_Response && $response->data['success']===true, 'Valid submission should succeed');
check(count($mails)===1 && $mails[0]['to']==='contact@galianab.fr', 'Only fixed recipient must receive a mail');
check(in_array('Reply-To: client@example.org', $mails[0]['headers'], true), 'Reply must go to client');
check(in_array('From: Galiana Brice <contact@galianab.fr>', $mails[0]['headers'], true), 'Sender must use business mailbox');
foreach (['Client Test', 'client@example.org', '0600000000', 'Coursan', 'Cuisine', 'Je souhaite'] as $value) check(strpos($mails[0]['body'], $value)!==false, 'Missing recap field: '.$value);
GBR_Contact::send(new Request($data));check(count($mails)===1, 'Repeated accepted request must not send duplicate');
reset_state();$mail_success=false;
$response=GBR_Contact::send(new Request(payload()));check($response instanceof WP_Error && $response->code==='gbr_mail', 'Mail failure must not report success');
reset_state();$data=payload();$data['email']="client@example.org\r\nBcc: other@example.org";
check(GBR_Contact::send(new Request($data)) instanceof WP_Error && count($mails)===0, 'Header injection must not send mail');
reset_state();$data=payload();$data['project']='Unexpected project';
check(GBR_Contact::send(new Request($data)) instanceof WP_Error && count($mails)===0, 'Invalid choice must be rejected');
reset_state();$data=payload();$data['website']='spam';
check(GBR_Contact::send(new Request($data)) instanceof WP_Error && count($mails)===0, 'Honeypot must block send');
reset_state();$data=payload();$data['nonce']='invalid';
check(GBR_Contact::send(new Request($data)) instanceof WP_Error && count($mails)===0, 'Invalid token must block send');
reset_state();$data=payload();$data['issued']=time()-7200;$data['nonce']=wp_create_nonce('gbr-contact-'.$data['issued']);
check(GBR_Contact::send(new Request($data)) instanceof WP_Error && count($mails)===0, 'Expired form must block send');
reset_state();
for($i=0;$i<6;$i++) { $data=payload();$data['request_id']='test-request-00000000'.$i;$response=GBR_Contact::send(new Request($data)); }
check($response instanceof WP_Error && $response->code==='gbr_limit' && count($mails)===5, 'IP rate limit must prevent sixth send');
echo "PASS: fixed recipient, Reply-To, recap fields, no client auto-email, failure path, validation, origin/token checks, throttling and duplicate prevention.\n";
