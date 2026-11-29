<?php
// Ce fichier est chargé uniquement par le point d'entrée du framework.
if (!defined('EASYFRAME_CHARGE')) {
    http_response_code(403);
    exit;
}
?>
<main id="contenu" class="container page-content" tabindex="-1">
    <h1>Nous contacter</h1>
    <p>Une question ? Écrivez-nous à l'aide de ce formulaire.</p>
    <?php formulaire($arrayForm, $pageSecure, $resultatForm); ?>
</main>
