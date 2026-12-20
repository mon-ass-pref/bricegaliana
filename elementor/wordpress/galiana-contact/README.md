# Galiana — Formulaire de contact

Extension propre au site de Brice Galiana, à utiliser avec le bloc HTML Contact version 3.

## Installation

1. Télécharger `galiana-contact.zip` depuis la page Codes Elementor.
2. Dans WordPress : Extensions → Ajouter une extension → Téléverser une extension.
3. Sélectionner le ZIP, installer puis activer **Galiana — Formulaire de contact**.
4. Configurer l’envoi WordPress avec la boîte IONOS **contact@galianab.fr**, par exemple dans FluentSMTP. Le mot de passe de la boîte reste exclusivement dans WordPress, jamais dans les blocs HTML ni dans GitHub.
5. Coller le nouveau bloc Contact et faire un essai depuis la page publique. Contrôler la réception dans la boîte de Brice et que le bouton Répondre vise bien l’adresse du client test.

Le ZIP s’installe directement : ne pas le décompresser avant de le téléverser.

## Comportement

- Destinataire fixé côté serveur : **contact@galianab.fr**.
- Expéditeur : Galiana Brice <contact@galianab.fr>.
- Reply-To : adresse e-mail validée du client.
- Mail en texte brut : nom, e-mail, téléphone, ville, type de projet et description.
- Aucun e-mail automatique au client. Confirmation sur la page après acceptation de l’envoi par WordPress.
- En cas d’échec, pas de fausse confirmation ; les champs restent remplis.
- Aucun enregistrement des coordonnées et messages dans une table propre à cette extension. La boîte mail et un éventuel journal SMTP suivent leurs propres réglages.
- Validation côté serveur, champ piège, vérification d’origine et nonce WordPress, limitation des tentatives et dédoublonnage des réenvois.

L’acceptation par `wp_mail()` ne prouve pas à elle seule la livraison en boîte de réception. L’essai réel de réception reste nécessaire une fois l’extension et SMTP configurés.

La politique de confidentialité doit être complétée avec les informations réelles de Brice et ses durées de conservation avant l’ouverture du site au public.

## Références

- https://developer.wordpress.org/reference/functions/wp_mail/
- https://developer.wordpress.org/rest-api/extending-the-rest-api/adding-custom-endpoints/
- https://developer.wordpress.org/reference/functions/wp_verify_nonce/
