<?php
// Ce fichier est chargé uniquement par le point d'entrée du framework.
if (!defined('EASYFRAME_CHARGE')) {
    http_response_code(403);
    exit;
}

// Les réglages du site. Aucun outil d'installation ni base de données nécessaire.
$headHTML = [
    'titre' => 'EasyFrame',
    'auteur' => 'Votre nom',
    'description' => 'Un site simple avec EasyFrame.',
    'logo' => 'logo.webp',
    'favicon' => 'logo.webp',
    'copyright' => 'Tous droits réservés',

    // true pendant le développement, false sur votre hébergement.
    'debug' => false,
    // Installation normale : copiez le contenu du framework à la racine du site.
    // Laissez null : le chemin est détecté, sans dépendre du nom du dossier local.
    'base' => null,
    // Votre domaine public, sans slash final. Laissez vide pendant les essais locaux.
    'url_site' => '', // Exemple : https://www.monsite.fr
    // SEO : personnalisez ces valeurs pour votre propre site.
    'langue' => 'fr', // Langue du contenu : fr, en, fr-CA...
    'locale' => 'fr_FR', // Langue/région pour les aperçus de partage.
    'titre_format' => '{page} | {site}', // '{page}' seul pour ne pas ajouter le nom.
    'indexation' => true, // false en préproduction. Aussi bloquée si url_site est vide ou debug=true.
    'image_partage' => '', // Image de votre activité dans img/, par exemple partage.jpg.
    'image_partage_alt' => '', // Description de cette image, sans HTML.
    'donnees_structurees' => true, // WebSite générique sur l'accueil public, sans données inventées.

    // false fonctionne aussi sans réécriture Apache : index.php?page=contact.
    'urls_html' => false,
    // En-têtes HTTP : base souple pour un site vitrine, personnalisable si besoin.
    'referrer_policy' => 'strict-origin-when-cross-origin',
    'frame_options' => 'SAMEORIGIN', // '' pour intégrer votre site dans une iframe externe ; DENY pour aucun cadre.
    'csp' => "base-uri 'self'", // Pas de restriction de scripts, styles, vidéos, cartes ou CDN par défaut.
    'permissions_policy' => '', // Vide : aucune permission navigateur désactivée par le framework.
    'cross_origin_resource_policy' => '', // Vide : aucune isolation des ressources imposée.
    // Activer HSTS seulement après validation du HTTPS du domaine.
    'hsts' => false,
    'hsts_sous_domaines' => false, // Ne pas imposer HTTPS aux autres sous-domaines par défaut.

    // Les clés ci-dessous sont utilisées dans root.php.
    'bootstrap' => 'bootstrap.min.css',
    'css' => 'style.css',
    'bootstrapjs' => 'bootstrap.min.js',

    // À configurer pour activer le contact. Ne jamais utiliser l'adresse du visiteur
    // comme expéditeur. L'hébergement doit permettre l'envoi avec mail().
    // Maximum d'envois tentés par formulaire et adresse réseau, sur 15 minutes.
    'contact_limite' => 5,
    'contact_periode' => 900,
    'contact_destinataire' => '',
    'contact_expediteur' => '', // Exemple : contact@votre-domaine.fr
];

// Une chaîne désigne une page ; un tableau crée un menu déroulant.
// Vous pouvez aussi utiliser une URL externe ou un ancien lien 'exemple.html'.
$menuHeader = [
    'info' => ['class' => '', 'color' => 'bg-body-tertiary', 'placement' => '', 'id' => 'menuHaut'],
    'Accueil' => 'accueil',
    'Exemple' => 'exemple',
    'Contact' => 'contact',
];
