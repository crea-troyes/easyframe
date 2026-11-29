<?php
// Ce fichier est chargé uniquement par le point d'entrée du framework.
if (!defined('EASYFRAME_CHARGE')) {
    http_response_code(403);
    exit;
}

// L'URL choisit une clé du tableau, jamais un chemin de fichier.
$pageDemandee = $_GET['page'] ?? 'accueil';
$pageSecure = is_string($pageDemandee) && isset($controleur[$pageDemandee])
    ? $pageDemandee : '404';

$vue = fichier_interne('layout', $controleur[$pageSecure]['layout'] . '/' . $controleur[$pageSecure]['nom'] . '.php');
if ($vue === false) {
    error_log('EasyFrame : vue absente pour ' . $pageSecure);
    $pageSecure = '404';
    $vue = fichier_interne('layout', 'front/404.php');
    if ($vue === false) {
        throw new RuntimeException('La vue 404 est absente.');
    }
}
if ($pageSecure === '404') {
    http_response_code(404);
}

// Le traitement est déclaré dans root.php et exécuté avant tout affichage.
$traitement = $controleur[$pageSecure]['traitement'];
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && $traitement === '') {
    header('Allow: GET, HEAD');
    refuser_requete(405, 'Cette page ne reçoit pas de formulaire');
}
if ($traitement !== '') {
    $fichierTraitement = fichier_interne('traitements', $traitement);
    if ($fichierTraitement === false) {
        throw new RuntimeException('Le traitement déclaré est invalide ou absent.');
    }
    require $fichierTraitement;
}

require_once __DIR__ . '/library/layout_header.php';
require_once __DIR__ . '/library/menu.php';
require_once __DIR__ . '/library/layout_footer.php';
show_header($headHTML, $controleur, $pageSecure);
show_menu($menuHeader, $headHTML, $pageSecure);
require $vue;
show_footer($headHTML, $controleur, $pageSecure);
