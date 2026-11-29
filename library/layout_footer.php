<?php
// Ce fichier est chargé uniquement par le point d'entrée du framework.
if (!defined('EASYFRAME_CHARGE')) {
    http_response_code(403);
    exit;
}

function show_footer($headHTML, $controleur, $pageSecure) {
    echo '<footer class="container site-footer"><hr><p class="text-center"><small>';
    echo e($headHTML['titre']) . ' — ' . e($headHTML['copyright']) . ' ' . date('Y');
    echo '</small></p></footer>';
    foreach (array_filter(array_map('trim', explode(',', $controleur[$pageSecure]['jsfoot']))) as $cle) {
        echo '<script defer src="' . e(ressource('js', $headHTML[$cle])) . '"></script>';
    }
    echo '</body></html>';
}
