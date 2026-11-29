<?php
// Ce fichier est chargé uniquement par le point d'entrée du framework.
if (!defined('EASYFRAME_CHARGE')) {
    http_response_code(403);
    exit;
}

// Échapper au moment d'afficher, conserver les données originales pour les traiter.
function e($valeur) {
    return htmlspecialchars((string) ($valeur ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Sans dépendance obligatoire à mbstring. À utiliser sur un texte UTF-8 valide.
function longueur_texte($texte) {
    return function_exists('mb_strlen')
        ? mb_strlen($texte, 'UTF-8') : preg_match_all('/./us', $texte);
}

function est_https() {
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (string) ($_SERVER['SERVER_PORT'] ?? '') === '443';
}

// Un chemin local ne doit jamais devenir une URL //autre-site ni contenir
// des caractères de contrôle susceptibles de modifier un en-tête HTTP.
function chemin_base_valide($chemin) {
    return is_string($chemin) && ($chemin === '' || str_starts_with($chemin, '/'))
        && !preg_match('~[\\\\\x00-\x20\x7f?#%]|//|(?:^|/)\.{1,2}(?:/|$)~', $chemin);
}

function base_site() {
    global $headHTML;
    if ($headHTML['base'] !== null) {
        $base = rtrim($headHTML['base'], '/');
    } else {
        // Utiliser uniquement le chemin du point d'entrée, jamais PATH_INFO.
        $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
        if (!is_string($script) || !str_starts_with($script, '/')) {
            return ''; // Cas d'un lancement en ligne de commande.
        }
        if (!str_ends_with($script, '/index.php')) {
            throw new RuntimeException('Le chemin du point d’entrée est invalide.');
        }
        $base = substr($script, 0, -strlen('/index.php'));
    }
    if (!chemin_base_valide($base)) {
        throw new RuntimeException('Le chemin base doit être local, sans espace ni caractères spéciaux.');
    }
    return $base;
}

function url($page = 'accueil') {
    global $headHTML;
    $base = base_site();
    if ($page === 'accueil') {
        return $base . '/index.php';
    }
    return $headHTML['urls_html']
        ? $base . '/' . rawurlencode($page) . '.html'
        : $base . '/index.php?page=' . rawurlencode($page);
}

function lien_menu($lien) {
    if (!is_string($lien) || preg_match('~[\\\\\x00-\x20\x7f]~', $lien)) {
        return '#';
    }
    // Conserver les liens .html historiques, les ancres et les URL externes sûres.
    if (preg_match('/^[a-zA-Z0-9_-]+$/D', $lien)) {
        return url($lien);
    }
    if (preg_match('/^[a-zA-Z0-9_-]+\.html$/D', $lien)) {
        return url(substr($lien, 0, -5));
    }
    if (preg_match('~^(https?://|mailto:|tel:|/|#)~i', $lien) && !str_starts_with($lien, '//')) {
        return $lien;
    }
    return '#';
}

// Comparer des chemins physiques déjà résolus, sur Unix comme sur Windows.
// Les chemins d'URL, eux, utilisent toujours des slashs.
function chemin_dans_dossier($chemin, $dossier) {
    $chemin = str_replace('\\', '/', $chemin);
    $prefixe = rtrim(str_replace('\\', '/', $dossier), '/') . '/';
    if (DIRECTORY_SEPARATOR === '\\') {
        return strncasecmp($chemin, $prefixe, strlen($prefixe)) === 0;
    }
    return str_starts_with($chemin, $prefixe);
}

function ressource($dossier, $fichier) {
    if (!in_array($dossier, ['css', 'js', 'img', 'fonts'], true)
        || !is_string($fichier) || !preg_match('~^[a-zA-Z0-9_-]+(?:[./][a-zA-Z0-9_-]+)*$~D', $fichier)) {
        throw new RuntimeException('Le chemin de la ressource est invalide.');
    }
    $racine = realpath(dirname(__DIR__)) . '/' . $dossier . '/';
    $chemin = realpath($racine . $fichier);
    if ($chemin !== false && !chemin_dans_dossier($chemin, $racine)) {
        throw new RuntimeException('La ressource sort de son dossier.');
    }
    $version = $chemin !== false && is_file($chemin) ? '?v=' . filemtime($chemin) : '';
    return base_site() . '/' . $dossier . '/' . $fichier . $version;
}

// Défense supplémentaire aux routes déclarées : aucun chemin extérieur au projet.
function fichier_interne($dossier, $fichier) {
    if (!in_array($dossier, ['layout', 'traitements'], true)
        || !is_string($fichier) || !preg_match('~^[a-zA-Z0-9_-]+(?:/[a-zA-Z0-9_-]+)*\.php$~D', $fichier)) {
        return false;
    }
    $racine = realpath(dirname(__DIR__)) . '/' . $dossier;
    $chemin = realpath(dirname(__DIR__) . '/' . $dossier . '/' . $fichier);
    return $chemin !== false && is_file($chemin)
        && chemin_dans_dossier($chemin, $racine) ? $chemin : false;
}

// Une nonce par réponse, utilisable dans une CSP personnalisée avec {nonce}.
function nonce_csp() {
    static $nonce = null;
    if ($nonce === null) {
        $nonce = bin2hex(random_bytes(16));
    }
    return $nonce;
}

// Une option d'en-tête doit rester sur une seule ligne, même dans la configuration.
function valeur_entete($valeur) {
    if (!is_string($valeur) || preg_match('/[\x00-\x1f\x7f]/', $valeur)) {
        throw new RuntimeException('Un réglage d’en-tête doit être un texte sans caractère de contrôle.');
    }
    return trim($valeur);
}

// Construire les politiques séparément pour pouvoir les vérifier sans les envoyer.
function entetes_configures($options = [], $https = false) {
    $entetes = ['X-Content-Type-Options' => 'nosniff'];
    $referent = valeur_entete($options['referrer_policy'] ?? 'strict-origin-when-cross-origin');
    if (!in_array($referent, ['', 'no-referrer', 'no-referrer-when-downgrade', 'origin',
        'origin-when-cross-origin', 'same-origin', 'strict-origin', 'strict-origin-when-cross-origin', 'unsafe-url'], true)) {
        throw new RuntimeException('La politique de référent est inconnue.');
    }
    if ($referent !== '') {
        $entetes['Referrer-Policy'] = $referent;
    }
    $cadres = strtoupper(valeur_entete($options['frame_options'] ?? 'SAMEORIGIN'));
    if (!in_array($cadres, ['', 'SAMEORIGIN', 'DENY'], true)) {
        throw new RuntimeException('frame_options doit être SAMEORIGIN, DENY ou une chaîne vide.');
    }
    $csp = rtrim(valeur_entete($options['csp'] ?? "base-uri 'self'"), '; ');
    if ($cadres !== '') {
        if (preg_match('/(?:^|;)\s*frame-ancestors(?:\s|;|$)/i', $csp)) {
            throw new RuntimeException('Laissez frame_options vide pour personnaliser frame-ancestors dans csp.');
        }
        $entetes['X-Frame-Options'] = $cadres;
        $csp .= ($csp !== '' ? '; ' : '') . "frame-ancestors " . ($cadres === 'DENY' ? "'none'" : "'self'");
    }
    if ($csp !== '') {
        $entetes['Content-Security-Policy'] = str_replace('{nonce}', nonce_csp(), $csp);
    }
    // Aucune interdiction de caméra, carte, vidéo ou ressource externe par défaut.
    $permissions = valeur_entete($options['permissions_policy'] ?? '');
    if ($permissions !== '') {
        $entetes['Permissions-Policy'] = $permissions;
    }
    $ressources = valeur_entete($options['cross_origin_resource_policy'] ?? '');
    if (!in_array($ressources, ['', 'same-origin', 'same-site', 'cross-origin'], true)) {
        throw new RuntimeException('La politique Cross-Origin-Resource-Policy est inconnue.');
    }
    if ($ressources !== '') {
        $entetes['Cross-Origin-Resource-Policy'] = $ressources;
    }
    if (!empty($options['hsts']) && $https) {
        $duree = $options['hsts_max_age'] ?? 31536000;
        if (!is_int($duree) || $duree < 0 || $duree > 63072000) {
            throw new RuntimeException('hsts_max_age doit être un entier de 0 à 63072000 secondes.');
        }
        $entetes['Strict-Transport-Security'] = 'max-age=' . $duree
            . (!empty($options['hsts_sous_domaines']) ? '; includeSubDomains' : '');
    }
    return $entetes;
}

function entetes_securite($options = []) {
    $entetes = entetes_configures($options, est_https());
    header_remove('X-Powered-By');
    // Permettre aux réglages de remplacer la politique minimale de démarrage.
    // Cela ne supprime pas une politique ajoutée ensuite par Apache ou un proxy.
    foreach (['Content-Security-Policy', 'X-Frame-Options', 'Referrer-Policy',
        'Permissions-Policy', 'Cross-Origin-Resource-Policy', 'Strict-Transport-Security'] as $nom) {
        header_remove($nom);
    }
    header('Content-Type: text/html; charset=UTF-8');
    header('Cache-Control: no-cache');
    foreach ($entetes as $nom => $valeur) {
        header($nom . ': ' . $valeur);
    }
}

function refuser_requete($statut, $message) {
    http_response_code($statut);
    header('X-Robots-Tag: noindex');
    header('Cache-Control: no-store');
    echo '<!doctype html><html lang="fr"><meta charset="UTF-8"><title>Requête refusée</title><h1>' . e($message) . '</h1></html>';
    exit;
}

function verifier_requete() {
    $methode = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if (!in_array($methode, ['GET', 'HEAD', 'POST'], true)) {
        header('Allow: GET, HEAD, POST');
        refuser_requete(405, 'Méthode non autorisée');
    }
    // Les requêtes PATH_INFO n'ont aucun usage dans ce petit routeur.
    if (!empty($_SERVER['PATH_INFO'])) {
        refuser_requete(404, 'Page introuvable');
    }
    $longueur = (string) ($_SERVER['CONTENT_LENGTH'] ?? '0');
    if (!ctype_digit($longueur) || strlen($longueur) > 10 || (int) $longueur > 65536
        || count($_POST, COUNT_RECURSIVE) > 200 || count($_GET, COUNT_RECURSIVE) > 100) {
        refuser_requete(413, 'Requête trop volumineuse');
    }
    // Vérifier aussi les valeurs quand le transport n'annonce pas de longueur.
    $taillePost = 0;
    array_walk_recursive($_POST, function ($valeur, $cle) use (&$taillePost) {
        $taillePost += strlen((string) $cle) + (is_string($valeur) ? strlen($valeur) : 0);
    });
    if ($taillePost > 65536) {
        refuser_requete(413, 'Requête trop volumineuse');
    }
    if ($methode === 'POST') {
        $type = strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0]));
        if (!in_array($type, ['application/x-www-form-urlencoded', 'multipart/form-data'], true) || $_FILES !== []) {
            refuser_requete(415, 'Format de formulaire non pris en charge');
        }
        // Complément au jeton CSRF ; ne dépend pas de HTTP_HOST ou d'un proxy.
        if (($_SERVER['HTTP_SEC_FETCH_SITE'] ?? '') === 'cross-site') {
            refuser_requete(403, 'Soumission externe refusée');
        }
    }
}

function demarrer_session() {
    global $headHTML;
    if (session_status() === PHP_SESSION_NONE) {
        session_name('EASYFRAME_' . substr(hash('sha256', dirname(__DIR__)), 0, 12));
        $ouverte = session_start([
            'use_cookies' => true,
            'use_only_cookies' => true,
            'use_trans_sid' => false,
            'cookie_lifetime' => 0,
            'cookie_domain' => '',
            'use_strict_mode' => true,
            'cookie_httponly' => true,
            'cookie_secure' => est_https(),
            'cookie_samesite' => 'Lax',
            'cookie_path' => base_site() . '/',
        ]);
        if (!$ouverte) {
            throw new RuntimeException('Impossible de démarrer la session de formulaire.');
        }
    }
}
