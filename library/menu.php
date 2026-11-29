<?php
// Ce fichier est chargé uniquement par le point d'entrée du framework.
if (!defined('EASYFRAME_CHARGE')) {
    http_response_code(403);
    exit;
}

function show_menu($menuHeader, $headHTML, $pageSecure) {
    $info = array_replace(['class' => '', 'color' => 'bg-body-tertiary', 'placement' => '', 'id' => 'menuHaut'], $menuHeader['info'] ?? []);
    echo '<header><nav aria-label="Navigation principale" class="navbar navbar-expand-lg site-navigation ' . e($info['class'] . ' ' . $info['color'] . ' ' . $info['placement']) . '"><div class="container">';
    echo '<a class="navbar-brand d-flex align-items-center gap-2" href="' . e(url()) . '">';
    if ($headHTML['logo'] !== '') {
        echo '<img src="' . e(ressource('img', $headHTML['logo'])) . '" width="30" height="30" alt="" class="site-logo">';
    }
    echo '<span class="site-name">' . e($headHTML['titre']) . '</span></a>';
    echo '<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#' . e($info['id']) . '" aria-controls="' . e($info['id']) . '" aria-expanded="false" aria-label="Afficher le menu"><span class="navbar-toggler-icon"></span></button>';
    echo '<div class="collapse navbar-collapse" id="' . e($info['id']) . '"><ul class="navbar-nav ms-auto">';
    $numero = 0;
    foreach ($menuHeader as $libelle => $lien) {
        if ($libelle === 'info') {
            continue;
        }
        if (is_array($lien)) {
            $id = $info['id'] . '-sous-menu-' . ++$numero;
            echo '<li class="nav-item dropdown"><button class="nav-link dropdown-toggle" id="' . e($id) . '" data-bs-toggle="dropdown" aria-expanded="false" type="button">' . e($libelle) . '</button><ul class="dropdown-menu" aria-labelledby="' . e($id) . '">';
            foreach ($lien as $sousLibelle => $sousLien) {
                afficher_lien_menu($sousLibelle, $sousLien, $pageSecure, 'dropdown-item');
            }
            echo '</ul></li>';
        } else {
            afficher_lien_menu($libelle, $lien, $pageSecure, 'nav-link');
        }
    }
    echo '</ul></div></div></nav></header>';
}

function afficher_lien_menu($libelle, $lien, $pageSecure, $classe) {
    $href = lien_menu($lien);
    $actif = $href === url($pageSecure);
    echo '<li class="nav-item"><a class="' . e($classe) . ($actif ? ' active' : '') . '" href="' . e($href) . '"' . ($actif ? ' aria-current="page"' : '') . '>' . e($libelle) . '</a></li>';
}
