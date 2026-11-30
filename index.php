<?php
// EasyFrame — PHP procédural, compatible PHP 8.2 à 8.5.
// Masquer les erreurs avant même de lire la configuration.
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');
ini_set('zend.exception_ignore_args', '1'); // Ne pas journaliser les arguments sensibles.
error_reporting(E_ALL);
define('EASYFRAME_CHARGE', true);
require_once __DIR__ . '/library/fonctions.php';

// Garder la réponse en mémoire : une erreur ne révèle pas une page partielle.
$niveauBuffer = ob_get_level();
ob_start();
$afficherErreur = function ($erreur) use ($niveauBuffer) {
    global $headHTML;
    while (ob_get_level() > $niveauBuffer) {
        ob_end_clean();
    }
    http_response_code(500);
    header('X-Robots-Tag: noindex');
    header('Content-Type: text/html; charset=UTF-8');
    header('Cache-Control: no-store');
    echo '<!doctype html><html lang="fr"><meta charset="UTF-8"><title>Erreur</title>';
    echo '<h1>Une erreur est survenue</h1><p>Veuillez réessayer plus tard.</p>';
    if (!empty($headHTML['debug'])) {
        echo '<pre>' . e((string) $erreur) . '</pre>';
    }
    echo '</html>';
};
set_exception_handler(function ($erreur) use ($afficherErreur) {
    error_log((string) $erreur);
    $afficherErreur($erreur);
});
set_error_handler(function ($niveau, $message, $fichier, $ligne) {
    if (!(error_reporting() & $niveau)) {
        return false;
    }
    throw new ErrorException($message, 0, $niveau, $fichier, $ligne);
});
register_shutdown_function(function () use ($afficherErreur) {
    $erreur = error_get_last();
    if ($erreur && in_array($erreur['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
        $afficherErreur($erreur['message']);
    }
});

entetes_securite();
require_once __DIR__ . '/setting.php';
ini_set('display_errors', $headHTML['debug'] ? '1' : '0');
// Appliquer les choix de l'installateur après la lecture des réglages.
entetes_securite($headHTML);
verifier_requete();
require_once __DIR__ . '/root.php';
// Les documents sont générés avant les vues, sans menu, session ni traitement.
if (array_key_exists('document', $_GET)) {
    require_once __DIR__ . '/library/documents_seo.php';
    servir_document_seo($_GET['document']);
    exit;
}
require_once __DIR__ . '/controleur.php';
