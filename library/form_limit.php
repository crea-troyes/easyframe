<?php
// Ce fichier est chargé uniquement par le point d'entrée du framework.
if (!defined('EASYFRAME_CHARGE')) {
    http_response_code(403);
    exit;
}

// Limite commune aux sessions : changer de cookie ne remet pas le compteur à zéro.
// Aucun e-mail ni message n'est conservé, et l'IP n'est pas enregistrée en clair.
function limiter_envois($id, $adresse, $fichier = null, $maintenant = null) {
    global $headHTML;
    $limite = max(1, (int) ($headHTML['contact_limite'] ?? 5));
    $periode = max(60, (int) ($headHTML['contact_periode'] ?? 900));
    $maintenant = $maintenant ?? time();
    if (!is_string($adresse) || !filter_var($adresse, FILTER_VALIDATE_IP)) {
        error_log('EasyFrame : adresse réseau du client indisponible.');
        return false;
    }
    $fichier = $fichier ?? dirname(__DIR__) . '/stockage/contact-limites.php';
    // Refuser les liens symboliques et les fichiers anormalement volumineux.
    clearstatcache(true, $fichier);
    if (is_link($fichier) || (is_file($fichier) && filesize($fichier) > 2000000)) {
        error_log('EasyFrame : stockage de la limite d’envoi invalide.');
        return false;
    }
    $flux = @fopen($fichier, 'c+');
    if ($flux === false) {
        error_log('EasyFrame : autoriser PHP à écrire dans stockage/ pour les limites d’envoi.');
        return false; // En cas d'erreur de stockage, aucun e-mail ne part.
    }
    @chmod($fichier, 0600);
    try {
        if (!flock($flux, LOCK_EX)) {
            error_log('EasyFrame : verrouillage du compteur impossible.');
            return false;
        }
        $contenu = stream_get_contents($flux, 2000001);
        $entete = "<?php http_response_code(403); exit; ?>\n";
        if ($contenu === '') {
            $donnees = ['secret' => bin2hex(random_bytes(32)), 'clients' => []];
        } else {
            if (!str_starts_with($contenu, $entete)) {
                error_log('EasyFrame : compteur illisible, envoi refusé.');
                return false;
            }
            $donnees = json_decode(substr($contenu, strlen($entete)), true);
            if (!is_array($donnees) || !is_string($donnees['secret'] ?? null)
                || strlen($donnees['secret']) !== 64 || !is_array($donnees['clients'] ?? null)) {
                error_log('EasyFrame : compteur corrompu, envoi refusé.');
                return false;
            }
        }
        // Ne conserver que les fenêtres encore actives et borner la taille du fichier.
        foreach ($donnees['clients'] as $cle => $compteur) {
            if (!is_array($compteur) || !is_int($compteur['debut'] ?? null)
                || !is_int($compteur['nombre'] ?? null) || $compteur['debut'] <= $maintenant - $periode) {
                unset($donnees['clients'][$cle]);
            }
        }
        $cle = hash_hmac('sha256', $id . ':' . $adresse, $donnees['secret']);
        $compteur = $donnees['clients'][$cle] ?? ['debut' => $maintenant, 'nombre' => 0];
        if ($compteur['nombre'] >= $limite || count($donnees['clients']) >= 10000) {
            return false;
        }
        $compteur['nombre']++;
        $donnees['clients'][$cle] = $compteur;
        $contenu = $entete . json_encode($donnees, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        rewind($flux);
        if (!ftruncate($flux, 0) || fwrite($flux, $contenu) !== strlen($contenu) || !fflush($flux)) {
            error_log('EasyFrame : mise à jour du compteur impossible.');
            return false;
        }
        return true;
    } finally {
        flock($flux, LOCK_UN);
        fclose($flux);
    }
}
