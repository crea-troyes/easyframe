<?php
// Ce fichier est chargé uniquement par le point d'entrée du framework.
if (!defined('EASYFRAME_CHARGE')) {
    http_response_code(403);
    exit;
}

require_once __DIR__ . '/../library/form.php';
require_once __DIR__ . '/../library/form_process.php';
require __DIR__ . '/../formulaires/contact.php';
demarrer_session(); // Seulement les pages qui utilisent des formulaires.
header('Cache-Control: no-store');
$resultatForm = traitement_formulaire($arrayForm, $headHTML['contact_destinataire']);
if (isset($resultatForm['statut'])) {
    http_response_code($resultatForm['statut']);
    if ($resultatForm['statut'] === 429) {
        header('Retry-After: ' . max(60, (int) $headHTML['contact_periode']));
    }
}
if ($resultatForm['succes']) {
    $_SESSION['formulaires_envoyes'][$arrayForm['info']['id']] = true;
    // POST / Redirect / GET : actualiser ne renvoie pas le message.
    header('Location: ' . url('contact'), true, 303);
    exit;
}
