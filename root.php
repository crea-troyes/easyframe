<?php
// Ce fichier est chargé uniquement par le point d'entrée du framework.
if (!defined('EASYFRAME_CHARGE')) {
    http_response_code(403);
    exit;
}

// Les réglages communs : indiquez seulement les différences dans chaque page.
$pagesDefaut = [
    'title' => '',
    'description' => $headHTML['description'],
    'layout' => 'front',
    'css' => 'bootstrap,css',
    'cssasync' => '', // Facultatif : CSS secondaire chargé après le rendu.
    'jshead' => '',
    'jsfoot' => 'bootstrapjs',
    'traitement' => '',
    // SEO : la description commune peut être remplacée par un texte propre à la page.
    'indexation' => true, // Le réglage global false reste prioritaire.
    'canonical' => '', // Vide = URL calculée ; sinon adresse absolue choisie par vous.
    'image_partage' => null, // null hérite de setting.php ; '' désactive l'image sur cette page.
    'image_partage_alt' => null,
    'sitemap' => true, // Inclus automatiquement si la page est indexable et sa vue existe.
    'lastmod' => '', // Facultatif : date réelle de mise à jour, par exemple '2026-11-29'.
];

$controleur = [
    'accueil' => [
        'title' => 'Accueil', // Ne répétez pas le nom du site : titre_format le fait déjà.
    ],
    'exemple' => [
        'title' => "Page d'exemple",
        'description' => 'Exemples de mise en page, de couleurs et de boutons.',
        'indexation' => false, // Démonstration à retirer ou à adapter avant publication.
    ],
    'contact' => [
        'title' => 'Nous contacter',
        'description' => 'Contactez ' . $headHTML['titre'] . ' grâce au formulaire de contact.',
        'traitement' => 'contact.php',
    ],
    '404' => ['title' => 'Page introuvable', 'indexation' => false],
];

// Le nom de la vue correspond à la clé de la page, comme dans EasyFrame initial.
foreach ($controleur as $nom => $page) {
    $controleur[$nom] = array_replace($pagesDefaut, ['nom' => (string) $nom], $page);
}
