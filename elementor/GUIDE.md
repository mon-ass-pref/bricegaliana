# Blocs Galiana Brice pour Elementor

La page `elementor/` fournit un bouton **Copier le code** pour chaque bloc. Chaque code contient son HTML, ses styles et, si nécessaire, ses scripts. Aucun bloc commun de CSS n’est à ajouter ailleurs.

## Installation sur la page d’accueil

1. Ouvrir la page d’accueil avec Elementor.
2. Choisir la mise en page **Elementor Canvas** pour utiliser le menu et le pied de page fournis. Pour conserver le menu et le pied de page du thème, ne pas copier ces deux blocs.
3. Créer un conteneur pleine largeur, avec marges, padding et espacement entre widgets à zéro.
4. Ajouter un widget **HTML** pour chaque bloc. Copier le code entier depuis la page de copie et le coller dans le widget.
5. Enregistrer et vérifier le résultat dans un nouvel onglet du navigateur, sur la page publiée.

Ordre : En-tête et menu → Accueil → Bandeau des activités → Prestations → Réalisations → À propos → Contact → Pied de page.

Les codes sont également conservés dans le dossier `elementor/blocs/`, au format texte brut. Chaque fichier peut être ouvert dans GitHub ou téléchargé depuis la page de copie.

## Page Devis gratuit

Créer une autre page WordPress, intitulée **Devis gratuit**, avec le slug `devis-gratuit`. Ajouter son bloc HTML depuis la même page de copie. Le menu et le pied de page peuvent être repris aussi, s’ils ne sont pas déjà fournis par le thème.

Les boutons de la page d’accueil ouvrent `/devis-gratuit/` dans un nouvel onglet. Si l’adresse choisie est différente, la renseigner dans les réglages de la page de copie avant de recopier les blocs concernés.

Le lien public du Google Form peut être renseigné au même endroit. En l’absence de lien, le bouton d’ouverture du formulaire reste désactivé et l’explique clairement.

## Photos

Les photos et le logo utilisent des URL absolues sur la maquette GitHub pour fonctionner dès le collage. Il faut conserver ce dépôt public tant que ces adresses sont utilisées. Pour le site final, les images pourront être transférées dans la médiathèque WordPress puis leurs adresses remplacées dans les blocs.

## Styles et interactions

Les règles CSS sont limitées à l’identifiant propre à chaque bloc pour éviter de modifier les autres éléments du thème. Ne pas dupliquer le même bloc deux fois sur une seule page sans adapter ses identifiants.

Le menu mobile, les galeries, les fenêtres légales et l’ouverture du formulaire sont inclus dans leurs blocs respectifs. Le menu fourni est fixe en haut de page. Les ancres ont des identifiants `gb-…` et gardent un accès immédiat.

Les fenêtres légales restent des emplacements à compléter. Le bloc exporté pour WordPress n’affirme pas que le site WordPress est sans traceurs et n’ajoute pas une seconde bannière cookies : le lien Cookies ouvre une rubrique à compléter selon les services installés.

## Vérification

Le code reprend la version validée de la maquette. Les fichiers peuvent être vérifiés automatiquement, mais l’affichage final dépend aussi des réglages Elementor, du thème et des extensions WordPress. Contrôler la page publiée sur ordinateur et téléphone après collage.

Documentation Elementor : https://elementor.com/help/edit-html-elementor/

## Mise à jour pleine largeur — Version 2

Les neuf codes incluent une correction des conteneurs WordPress et Elementor qui les entourent : largeur maximale supprimée, marges et padding externes à zéro, aucun espace entre les widgets. Les espacements internes du design sont conservés. Le menu est fixé sur toute la largeur du navigateur. Les règles visent uniquement les conteneurs contenant un bloc Galiana.

Pour une page déjà construite : recharger la page de copie, recopier chaque bloc et remplacer intégralement le contenu de son widget HTML. Enregistrer, puis contrôler la page dans un nouvel onglet. Il ne faut pas ajouter le nouveau code à la suite de l’ancien ni créer des doublons de widgets.
