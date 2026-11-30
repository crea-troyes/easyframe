<?php
// Ce fichier est chargé uniquement par le point d'entrée du framework.
if (!defined('EASYFRAME_CHARGE')) {
    http_response_code(403);
    exit;
}

// Les adresses d'en-têtes ne doivent contenir aucun caractère de contrôle.
function adresse_mail_valide($adresse) {
    return is_string($adresse) && strlen($adresse) <= 254
        && !preg_match('/[\x00-\x20\x7F]/', $adresse)
        && filter_var($adresse, FILTER_VALIDATE_EMAIL) !== false;
}

function configuration_mail_valide($destinataire) {
    global $headHTML;
    return adresse_mail_valide($destinataire) && adresse_mail_valide($headHTML['contact_expediteur']);
}

// true signifie que le serveur a accepté l'envoi, pas que le message a été livré.
function envoi_formulaire($destinataire, $formulaire, $valeurs) {
    global $headHTML;
    $expediteur = $headHTML['contact_expediteur'];
    if (!configuration_mail_valide($destinataire)) {
        error_log('EasyFrame : configurer contact_destinataire et contact_expediteur dans setting.php.');
        return false;
    }
    if (!function_exists('mail')) {
        error_log('EasyFrame : la fonction mail() est indisponible.');
        return false;
    }
    $contenu = '<!doctype html><html lang="fr"><meta charset="UTF-8"><h1>Nouveau message</h1><dl>';
    foreach ($formulaire as $cle => $definition) {
        if ($cle === 'info') {
            continue;
        }
        $type = key($definition);
        $champ = $definition[$type];
        // Les champs de mot de passe ne doivent jamais être envoyés par e-mail.
        if ($type === 'submit' || ($champ['type'] ?? '') === 'password') {
            continue;
        }
        $valeur = $valeurs[$champ['name']] ?? '';
        $texte = is_array($valeur) ? implode(', ', $valeur) : $valeur;
        $contenu .= '<dt>' . e($champ['label'] ?? $champ['name']) . '</dt><dd>' . nl2br(e($texte)) . '</dd>';
    }
    $contenu .= '</dl></html>';
    $headers = [
        'MIME-Version' => '1.0',
        'Content-Type' => 'text/html; charset=UTF-8',
        'From' => $expediteur,
    ];
    $reponse = $valeurs['email'] ?? '';
    if (adresse_mail_valide($reponse)) {
        $headers['Reply-To'] = $reponse;
    }
    try {
        return mail($destinataire, 'Nouveau message depuis votre site', $contenu, $headers);
    } catch (ValueError | ErrorException $erreur) {
        error_log('EasyFrame : le transport e-mail a refusé le message.');
        return false;
    }
}
