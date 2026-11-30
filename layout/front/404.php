<?php
// Ce fichier est chargé uniquement par le point d'entrée du framework.
if (!defined('EASYFRAME_CHARGE')) {
    http_response_code(403);
    exit;
}
?>
<main id="contenu" class="container page-content" tabindex="-1">
    <h1>Page introuvable</h1>
    <p>Cette page n'existe pas ou a été déplacée.</p>
    <a href="<?= e(url()) ?>" class="btn btn-primary">Revenir à l'accueil</a>
</main>
