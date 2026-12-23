# Blocs Galiana Brice pour Elementor — Version 8

Remplacer uniquement le widget HTML **Accueil**. « Chaque avant mérite son » apparaît lettre par lettre. Dès le dernier « n », le mot « après » et la cuisine rénovée apparaissent ensemble en 140 ms.

Pour la nouvelle alternance crème et bordeaux, remplacer uniquement les widgets **À propos** et **Contact**. Les réglages SMTP et l’extension du formulaire restent identiques.

Pour utiliser le fond bordeaux et les textes contrastés, remplacer uniquement le contenu du widget HTML **Réalisations**. Les deux galeries sont incluses.

Pour ajouter les prestations dépliables de la version 4, remplacer uniquement le widget HTML **Prestations**. Chaque ligne se déplie au clic ou au clavier. Le lien en bas mène au formulaire. Pour ajuster les petits titres de toute la page, chercher `--gb-eyebrow-font-size:12px!important` dans Prestations et modifier uniquement `12px`.

## Les huit blocs

Menu → Accueil → Bandeau des activités → Prestations → Réalisations → À propos → Contact → Pied de page.

Chaque code comprend son HTML, ses styles et ses interactions. Ouvrir la page `elementor/`, cliquer sur Copier le code et remplacer intégralement le contenu du widget HTML correspondant dans Elementor. Ne pas coller le nouveau code à la suite de l’ancien. Utiliser Elementor Canvas pour reprendre notre menu et notre pied de page.

Les codes éliminent les marges, padding et espacements externes des conteneurs WordPress/Elementor qui entourent les blocs. Les espacements internes du design sont conservés.

Le menu est agrandi. Tous les boutons Devis gratuit conduisent au formulaire du bloc Contact, sur la page d’accueil. Il n’y a plus de page séparée ni de Google Form à configurer pour ce parcours.

Les ancres utilisent un saut immédiat, sans défilement animé, y compris si Elementor ajoute son propre comportement. Les liens externes, téléphoniques et e-mail conservent leur fonction normale.

## Activer le formulaire

1. Télécharger `wordpress/galiana-contact.zip` depuis la page de copie.
2. Dans WordPress : Extensions → Ajouter une extension → Téléverser une extension. Sélectionner le ZIP, installer, puis activer **Galiana — Formulaire de contact**.
3. Configurer l’envoi WordPress avec la boîte IONOS **contact@galianab.fr**, par exemple dans FluentSMTP. Ne jamais coller le mot de passe de la boîte dans les codes HTML.
4. Remplacer le bloc Contact dans Elementor par sa version 3.
5. Faire une demande d’essai depuis la page publique et vérifier la réception chez Brice. Vérifier également que Répondre vise l’e-mail du client test.

Le formulaire demande le nom, l’e-mail, le téléphone (facultatif), la ville du chantier, le type de projet et la description.

Brice reçoit un récapitulatif à **contact@galianab.fr**. Le Reply-To contient l’adresse validée du client. Aucun mail automatique n’est envoyé au client : après acceptation de l’envoi par WordPress, il voit uniquement la confirmation sur le site. En cas d’erreur, les champs sont conservés et aucune confirmation de succès n’est affichée.

Le formulaire visible sur l’aperçu GitHub ne transmet aucun mail. L’extension doit être active sur WordPress pour transmettre les demandes. Un retour positif de WordPress ne prouve pas à lui seul la livraison en boîte : l’essai de réception avec la configuration SMTP finale est nécessaire.

Les mentions légales et la politique de confidentialité restent à compléter pour le site final.

## Photos et maintenance

Les photos et le logo utilisent les adresses de la maquette GitHub. Garder le dépôt public tant que ces adresses sont utilisées. Ils pourront être transférés ensuite dans la médiathèque WordPress.

Ne pas dupliquer le même bloc deux fois sur une seule page sans adapter ses identifiants. Contrôler le résultat publié sur ordinateur et téléphone après collage.

## Sources techniques

- https://elementor.com/help/html-widget/
- https://developer.wordpress.org/reference/functions/wp_mail/
- https://developer.wordpress.org/rest-api/extending-the-rest-api/adding-custom-endpoints/
