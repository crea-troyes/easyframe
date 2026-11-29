<?php
// Ce fichier est chargé uniquement par le point d'entrée du framework.
if (!defined('EASYFRAME_CHARGE')) {
    http_response_code(403);
    exit;
}
require_once __DIR__ . '/seo.php';

// Le sitemap de ce projet n'annonce pas d'adresses sur un autre domaine/dossier.
function sitemap_adresse_locale($adresse, $urlSite) {
    if (!seo_url_valide($adresse) || !seo_url_valide($urlSite, true)) {
        return false;
    }
    $cible = parse_url($adresse);
    $site = parse_url($urlSite);
    if (!is_array($cible) || !is_array($site)) {
        return false;
    }
    $portCible = $cible['port'] ?? (strtolower($cible['scheme']) === 'https' ? 443 : 80);
    $portSite = $site['port'] ?? (strtolower($site['scheme']) === 'https' ? 443 : 80);
    if (strtolower($cible['scheme']) !== strtolower($site['scheme'])
        || strtolower($cible['host']) !== strtolower($site['host']) || $portCible !== $portSite) {
        return false;
    }
    $base = rtrim(rawurldecode($site['path'] ?? ''), '/');
    $chemin = rawurldecode($cible['path'] ?? '/');
    if (preg_match('~[\\\\\x00-\x1f\x7f]|(?:^|/)\.{1,2}(?:/|$)~', $chemin)) {
        return false;
    }
    return $base === '' || $chemin === $base || str_starts_with($chemin, $base . '/');
}

function sitemap_pages() {
    global $controleur;
    if (!seo_site_indexable()) {
        return [];
    }
    $urlSite = seo_url_site();
    $pages = [];
    foreach ($controleur as $nom => $page) {
        $nom = (string) $nom;
        if ($nom === '404' || !($page['indexation'] ?? true) || !($page['sitemap'] ?? true)) {
            continue;
        }
        if (fichier_interne('layout', $page['layout'] . '/' . $page['nom'] . '.php') === false) {
            continue;
        }
        if (($page['traitement'] ?? '') !== '' && fichier_interne('traitements', $page['traitement']) === false) {
            continue;
        }
        $adresse = seo_canonique($page, $nom);
        if (!sitemap_adresse_locale($adresse, $urlSite) || isset($pages[$adresse])) {
            continue;
        }
        if (strlen($adresse) > 2048) {
            throw new RuntimeException('Une adresse du sitemap dépasse 2048 caractères.');
        }
        // Pas de fausse date calculée à chaque visite ou à chaque déploiement.
        $date = $page['lastmod'] ?? '';
        if ($date !== '' && (!is_string($date) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $date, $parties)
            || !checkdate((int) $parties[2], (int) $parties[3], (int) $parties[1]))) {
            throw new RuntimeException('lastmod doit être une date réelle au format AAAA-MM-JJ.');
        }
        $pages[$adresse] = ['loc' => $adresse, 'lastmod' => $date];
        if (count($pages) > 50000) {
            throw new RuntimeException('Le sitemap simple est limité à 50000 adresses.');
        }
    }
    return array_values($pages);
}

function sitemap_xml($pages) {
    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($pages as $page) {
        $xml .= '  <url><loc>' . htmlspecialchars($page['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</loc>';
        if ($page['lastmod'] !== '') {
            $xml .= '<lastmod>' . $page['lastmod'] . '</lastmod>';
        }
        $xml .= "</url>\n";
    }
    $xml .= "</urlset>\n";
    if (strlen($xml) > 50 * 1024 * 1024) {
        throw new RuntimeException('Le sitemap dépasse 50 Mio.');
    }
    return $xml;
}

function robots_txt() {
    $urlSite = seo_url_site();
    $base = $urlSite !== '' ? (parse_url($urlSite, PHP_URL_PATH) ?? '') : base_site();
    $prefixe = rtrim($base, '/') . '/';
    $texte = "# Généré automatiquement par EasyFrame.\nUser-agent: *\n";
    // Laisser les moteurs lire noindex : robots.txt ne sert pas à désindexer.
    $texte .= 'Allow: ' . $prefixe . "\n";
    foreach (['library/', 'layout/', 'formulaires/', 'traitements/', 'tests/', 'stockage/', 'setting.php', 'root.php', 'controleur.php', '.git/'] as $chemin) {
        $texte .= 'Disallow: ' . $prefixe . $chemin . "\n";
    }
    if (sitemap_pages() !== []) {
        $texte .= "\nSitemap: " . $urlSite . "/sitemap.xml\n";
    } else {
        $texte .= "\n# Aucun sitemap public : vérifier url_site, debug et indexation.\n";
    }
    return $texte;
}

function servir_document_seo($document) {
    if (!is_string($document) || !in_array($document, ['robots', 'sitemap'], true)) {
        refuser_requete(404, 'Document introuvable');
    }
    if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
        header('Allow: GET, HEAD');
        refuser_requete(405, 'Méthode non autorisée');
    }
    header('X-Robots-Tag: noindex');
    header('Cache-Control: no-cache'); // Toujours à jour avec les réglages et routes.
    if ($document === 'robots') {
        $contenu = robots_txt();
        header('Content-Type: text/plain; charset=UTF-8');
    } else {
        $pages = sitemap_pages();
        if ($pages === []) {
            http_response_code(404);
            header('Content-Type: text/plain; charset=UTF-8');
            $contenu = "Sitemap indisponible : renseignez url_site et vérifiez les réglages d'indexation de vos pages.\n";
        } else {
            $contenu = sitemap_xml($pages);
            header('Content-Type: application/xml; charset=UTF-8');
        }
    }
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') {
        echo $contenu;
    }
}
