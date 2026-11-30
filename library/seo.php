<?php
// Ce fichier est chargé uniquement par le point d'entrée du framework.
if (!defined('EASYFRAME_CHARGE')) {
    http_response_code(403);
    exit;
}

// Les adresses SEO viennent de la configuration, jamais du domaine de la requête.
function seo_url_valide($adresse, $base = false) {
    if (!is_string($adresse) || !filter_var($adresse, FILTER_VALIDATE_URL)
        || preg_match('/[\x00-\x20\x7f]|%0[ad]/i', $adresse)) {
        return false;
    }
    $parties = parse_url($adresse);
    return is_array($parties) && in_array(strtolower($parties['scheme'] ?? ''), ['http', 'https'], true)
        && !isset($parties['user']) && !isset($parties['pass'])
        && !isset($parties['fragment']) && (!$base || !isset($parties['query']));
}

function seo_url_site() {
    global $headHTML;
    $adresse = rtrim($headHTML['url_site'], '/');
    if ($adresse !== '' && !seo_url_valide($adresse, true)) {
        throw new RuntimeException('url_site doit être une adresse http(s) complète, sans identifiants, paramètres ni fragment.');
    }
    return $adresse;
}

// Réglages communs aux pages HTML et aux documents d'exploration.
function seo_site_indexable() {
    global $headHTML;
    return seo_url_site() !== '' && empty($headHTML['debug']) && ($headHTML['indexation'] ?? true);
}

function seo_canonique($page, $nom) {
    $urlSite = seo_url_site();
    if ($urlSite === '') {
        return '';
    }
    $adresse = $page['canonical'] ?? '';
    if ($adresse === '') {
        $adresse = $urlSite . substr(url($nom), strlen(base_site()));
    }
    if (!seo_url_valide($adresse)) {
        throw new RuntimeException('La canonique doit être une adresse http(s) absolue, sans fragment ni identifiants.');
    }
    return $adresse;
}

function seo_titre($page) {
    global $headHTML;
    $titre = trim($page['title']) !== '' ? trim($page['title']) : ucfirst($page['nom']);
    $site = trim($headHTML['titre']);
    if ($titre === $site || $site === '') {
        return $titre;
    }
    return strtr($headHTML['titre_format'] ?? '{page} | {site}', ['{page}' => $titre, '{site}' => $site]);
}

function seo_image($page, $urlSite) {
    global $headHTML;
    $image = $page['image_partage'] ?? ($headHTML['image_partage'] ?? '');
    if ($image === '' || $urlSite === '') {
        return [];
    }
    // Réutiliser la validation des ressources locales, sans requête réseau.
    ressource('img', $image);
    $chemin = dirname(__DIR__) . '/img/' . $image;
    $taille = is_file($chemin) ? @getimagesize($chemin) : false;
    if ($taille === false || !in_array($taille['mime'] ?? '', ['image/jpeg', 'image/png', 'image/webp'], true)) {
        error_log('EasyFrame : image_partage absente ou non prise en charge ; balises image omises.');
        return [];
    }
    return [
        'url' => $urlSite . '/img/' . $image,
        'largeur' => $taille[0], 'hauteur' => $taille[1], 'type' => $taille['mime'],
        'alt' => $page['image_partage_alt'] ?? ($headHTML['image_partage_alt'] ?? ''),
    ];
}

function seo_page($page, $nom) {
    global $headHTML;
    $langue = $headHTML['langue'] ?? 'fr';
    if (!is_string($langue) || !preg_match('/^[a-zA-Z]{2,3}(?:-[a-zA-Z0-9]{2,8})*$/D', $langue)) {
        throw new RuntimeException('Le code langue doit être simple, par exemple fr ou fr-CA.');
    }
    $urlSite = seo_url_site();
    $statut = http_response_code() ?: 200;
    $publique = seo_site_indexable() && ($page['indexation'] ?? true)
        && $nom !== '404' && $statut === 200
        && in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true);
    $canonique = $publique ? seo_canonique($page, $nom) : '';
    return [
        'titre' => seo_titre($page),
        'description' => trim($page['description'] ?? '') !== '' ? trim($page['description']) : trim($headHTML['description']),
        'langue' => $langue,
        'locale' => $headHTML['locale'] ?? '',
        'publique' => $publique,
        'robots' => $publique ? 'index,follow,max-image-preview:large' : 'noindex,follow',
        'canonical' => $canonique,
        'url_site' => $urlSite,
        'image' => $publique ? seo_image($page, $urlSite) : [],
    ];
}

function afficher_seo($seo, $nom) {
    global $headHTML;
    echo '<title>' . e($seo['titre']) . '</title>';
    if ($seo['description'] !== '') {
        echo '<meta name="description" content="' . e($seo['description']) . '">';
    }
    echo '<meta name="robots" content="' . e($seo['robots']) . '">';
    if (!$seo['publique']) {
        return; // Pas de domaine de démonstration, de partage ou de schéma en local/erreur.
    }
    echo '<link rel="canonical" href="' . e($seo['canonical']) . '">';
    foreach ([
        'og:type' => 'website', 'og:site_name' => $headHTML['titre'],
        'og:title' => $seo['titre'], 'og:description' => $seo['description'], 'og:url' => $seo['canonical'],
    ] as $propriete => $valeur) {
        if ($valeur !== '') {
            echo '<meta property="' . e($propriete) . '" content="' . e($valeur) . '">';
        }
    }
    if (preg_match('/^[a-z]{2,3}_[A-Z]{2}$/D', $seo['locale'])) {
        echo '<meta property="og:locale" content="' . e($seo['locale']) . '">';
    }
    $image = $seo['image'];
    $grandeImage = $image && $image['largeur'] >= 300 && $image['hauteur'] >= 157;
    echo '<meta name="twitter:card" content="' . ($grandeImage ? 'summary_large_image' : 'summary') . '">';
    echo '<meta name="twitter:title" content="' . e($seo['titre']) . '">';
    if ($seo['description'] !== '') {
        echo '<meta name="twitter:description" content="' . e($seo['description']) . '">';
    }
    if ($image) {
        foreach (['og:image' => $image['url'], 'og:image:width' => $image['largeur'], 'og:image:height' => $image['hauteur'], 'og:image:type' => $image['type']] as $propriete => $valeur) {
            echo '<meta property="' . $propriete . '" content="' . e($valeur) . '">';
        }
        echo '<meta name="twitter:image" content="' . e($image['url']) . '">';
        if ($image['alt'] !== '') {
            echo '<meta property="og:image:alt" content="' . e($image['alt']) . '">';
            echo '<meta name="twitter:image:alt" content="' . e($image['alt']) . '">';
        }
    }
    if ($nom === 'accueil' && !empty($headHTML['donnees_structurees'])) {
        // Décrire seulement le site réel : ni adresse, ni avis, ni activité inventés.
        $donnees = [
            '@context' => 'https://schema.org', '@type' => 'WebSite',
            'name' => $headHTML['titre'], 'url' => $seo['canonical'],
            'description' => $seo['description'], 'inLanguage' => $seo['langue'],
        ];
        echo '<script type="application/ld+json" nonce="' . e(nonce_csp()) . '">';
        echo json_encode($donnees, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR);
        echo '</script>';
    }
}
