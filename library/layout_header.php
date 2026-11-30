<?php
// Ce fichier est chargé uniquement par le point d'entrée du framework.
if (!defined('EASYFRAME_CHARGE')) {
    http_response_code(403);
    exit;
}

require_once __DIR__ . '/seo.php';

function show_header($headHTML, $controleur, $pageSecure) {
    $page = $controleur[$pageSecure];
    $seo = seo_page($page, $pageSecure);
    header('X-Robots-Tag: ' . $seo['robots']);
    echo '<!doctype html><html lang="' . e($seo['langue']) . '" data-bs-theme="light" prefix="og: https://ogp.me/ns#"><head><meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<meta name="color-scheme" content="light dark">';
    // Avant les CSS et sans defer : appliquer le thème avant le premier affichage.
    // Fichier local, également utilisable avec une CSP plus stricte personnalisée.
    echo '<script src="' . e(ressource('js', 'theme.js')) . '"></script>';
    afficher_seo($seo, $pageSecure);
    if (trim($headHTML['auteur']) !== '') {
        echo '<meta name="author" content="' . e($headHTML['auteur']) . '">';
    }
    echo '<link rel="icon" href="' . e(ressource('img', $headHTML['favicon'])) . '">';
    foreach (array_filter(array_map('trim', explode(',', $page['css']))) as $cle) {
        echo '<link rel="stylesheet" href="' . e(ressource('css', $headHTML[$cle])) . '">';
    }
    // Réserver ce mécanisme aux CSS secondaires ; les styles principaux sont ci-dessus.
    foreach (array_filter(array_map('trim', explode(',', $page['cssasync']))) as $cle) {
        $href = e(ressource('css', $headHTML[$cle]));
        echo '<link rel="stylesheet" href="' . $href . '" media="print" data-css-differe>';
        echo '<noscript><link rel="stylesheet" href="' . $href . '"></noscript>';
    }
    if (trim($page['cssasync']) !== '') {
        echo '<script defer src="' . e(ressource('js', 'easyframe.js')) . '"></script>';
    }
    foreach (array_filter(array_map('trim', explode(',', $page['jshead']))) as $cle) {
        echo '<script defer src="' . e(ressource('js', $headHTML[$cle])) . '"></script>';
    }
    echo '</head><body><a class="skip-link" href="#contenu">Aller au contenu</a>';
}
