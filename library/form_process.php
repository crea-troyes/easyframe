<?php
// Ce fichier est chargé uniquement par le point d'entrée du framework.
if (!defined('EASYFRAME_CHARGE')) {
    http_response_code(403);
    exit;
}

// Lire uniquement les champs définis par le développeur, jamais des règles du POST.
function verifier_formulaire($formulaire, $donnees) {
    $resultat = ['valeurs' => [], 'erreurs' => [], 'message' => '', 'succes' => false];
    foreach ($formulaire as $cle => $definition) {
        if ($cle === 'info') {
            continue;
        }
        $type = key($definition);
        $champ = $definition[$type];
        if ($type === 'submit') {
            continue;
        }
        $nom = $champ['name'];
        $regle = (string) ($champ['verif'] ?? '');
        if (!in_array($regle, ['', 'no', 'obligatoire', 'mail', 'number', 'name', 'pseudo', 'phone_fr', 'password'], true)
            && !ctype_digit($regle) && !preg_match('/^same=[a-zA-Z0-9_-]+$/D', $regle)) {
            throw new RuntimeException('Règle de validation inconnue : ' . $regle);
        }
        $valeur = $donnees[$nom] ?? ($type === 'checkbox' ? [] : '');
        if ($type === 'checkbox') {
            if (!is_array($valeur) || count($valeur) > count($champ['input'])) {
                $resultat['erreurs'][$nom] = 'Choisissez des valeurs valides.';
                $valeur = [];
            }
            $options = array_map(function ($option) {
                return str_replace(',checked', '', (string) $option);
            }, array_keys($champ['input']));
            foreach ($valeur as $choix) {
                if (!is_string($choix) || !in_array($choix, $options, true)) {
                    $resultat['erreurs'][$nom] = 'Choisissez des valeurs valides.';
                    $valeur = [];
                    break;
                }
            }
        } elseif (!is_string($valeur)) {
            $resultat['erreurs'][$nom] = 'Valeur incorrecte.';
            $valeur = '';
        } else {
            // Borner le travail sur une valeur hostile avant les expressions régulières.
            if (strlen($valeur) > min(65536, 4 * ($champ['maxlength'] ?? 5000))) {
                $resultat['erreurs'][$nom] = 'Ce texte est trop long.';
                $valeur = '';
            } elseif (!preg_match('//u', $valeur) || preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $valeur)) {
                $resultat['erreurs'][$nom] = 'Le texte contient des caractères invalides.';
                $valeur = '';
            }
            $valeur = ($champ['type'] ?? '') === 'password' ? $valeur : trim($valeur);
        }
        if ($type === 'checkbox') {
            $valeur = array_values(array_unique($valeur));
        }
        $resultat['valeurs'][$nom] = $valeur;
        if (isset($resultat['erreurs'][$nom])) {
            continue;
        }
        $regle = (string) ($champ['verif'] ?? '');
        $vide = $valeur === '' || $valeur === [];
        $obligatoire = $regle !== '' && $regle !== 'no';
        if ($vide) {
            if ($obligatoire) {
                $resultat['erreurs'][$nom] = 'Veuillez renseigner ce champ.';
            }
            continue;
        }
        // Limite par défaut même si le champ n'a aucune règle spécifique.
        if (is_string($valeur) && longueur_texte($valeur) > ($champ['maxlength'] ?? 5000)) {
            $resultat['erreurs'][$nom] = 'Ce texte est trop long.';
            continue;
        }
        if ($type === 'select' || $type === 'radio') {
            $options = array_map('strval', array_keys($champ[$type === 'select' ? 'option' : 'input']));
            if (!in_array($valeur, $options, true)) {
                $resultat['erreurs'][$nom] = 'Choisissez une valeur de la liste.';
            }
        }
        if (!is_string($valeur)) {
            continue;
        }
        $valide = true;
        switch ($regle) {
            case 'mail':
                $valide = filter_var($valeur, FILTER_VALIDATE_EMAIL) !== false;
                break;
            case 'number':
                $valide = is_numeric($valeur);
                break;
            case 'name':
                $valide = preg_match("/^[\p{L} .,'’\-]{2,100}$/u", $valeur) === 1;
                break;
            case 'pseudo':
                $valide = preg_match('/^[\p{L}\p{N}_-]{3,40}$/u', $valeur) === 1;
                break;
            case 'phone_fr':
                $valide = preg_match('/^0[1-9](?:[ .-]?[0-9]{2}){4}$/D', $valeur) === 1;
                break;
            case 'password':
                $valide = longueur_texte($valeur) >= 12;
                break;
            default:
                if (str_starts_with($regle, 'same=')) {
                    $autre = $donnees[substr($regle, 5)] ?? null;
                    $valide = is_string($autre) && $valeur === (($champ['type'] ?? '') === 'password' ? $autre : trim($autre));
                } elseif (ctype_digit($regle)) {
                    $valide = longueur_texte($valeur) >= (int) $regle;
                } elseif (!in_array($regle, ['', 'no', 'obligatoire'], true)) {
                    throw new RuntimeException('Règle de validation inconnue : ' . $regle);
                }
        }
        if (!$valide) {
            $resultat['erreurs'][$nom] = match ($regle) {
                'mail' => 'Veuillez indiquer une adresse e-mail valide.',
                'number' => 'Veuillez indiquer un nombre.',
                'phone_fr' => 'Veuillez indiquer un numéro français à 10 chiffres.',
                'password' => 'Utilisez au moins 12 caractères.',
                default => 'Veuillez vérifier ce champ.',
            };
        }
    }
    foreach ($formulaire as $cle => $definition) {
        if ($cle !== 'info' && (current($definition)['type'] ?? '') === 'password') {
            unset($resultat['valeurs'][current($definition)['name']]);
        }
    }
    return $resultat;
}

function traitement_formulaire($formulaire, $destinataire) {
    global $headHTML;
    demarrer_session();
    $resultat = ['valeurs' => [], 'erreurs' => [], 'message' => '', 'succes' => false];
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        return $resultat;
    }
    $id = $formulaire['info']['id'];
    $jeton = $_POST['csrf'] ?? null;
    $jetonSession = $_SESSION['csrf'][$id] ?? null;
    $dateJeton = $_SESSION['csrf_dates'][$id] ?? null;
    if (($_POST['send'] ?? null) !== $id || !is_string($jeton) || !is_string($jetonSession)
        || strlen($jeton) !== 64 || !ctype_xdigit($jeton)
        || !is_int($dateJeton) || $dateJeton > time() || time() - $dateJeton > 3600
        || !hash_equals($jetonSession, $jeton)) {
        $resultat['statut'] = 403;
        $resultat['message'] = 'Ce formulaire a expiré. Veuillez réessayer.';
        return $resultat;
    }
    // Champ piège, sans suivi du visiteur ni service extérieur.
    if (($_POST['website'] ?? '') !== '') {
        $resultat['statut'] = 400;
        $resultat['message'] = 'Le formulaire ne peut pas être envoyé.';
        return $resultat;
    }
    $resultat = verifier_formulaire($formulaire, $_POST);
    if ($resultat['erreurs'] !== []) {
        $resultat['statut'] = 422;
        $resultat['message'] = 'Veuillez corriger les champs indiqués.';
        return $resultat;
    }
    require_once __DIR__ . '/form_mail.php';
    if (!configuration_mail_valide($destinataire)) {
        error_log('EasyFrame : configurer contact_destinataire et contact_expediteur dans setting.php.');
        $resultat['statut'] = 503;
        $resultat['message'] = 'Le service de contact est temporairement indisponible.';
        return $resultat;
    }
    require_once __DIR__ . '/form_limit.php';
    if (!limiter_envois($id, $_SERVER['REMOTE_ADDR'] ?? '')) {
        $resultat['statut'] = 429;
        $resultat['message'] = 'Envoi indisponible pour le moment. Veuillez patienter avant de réessayer.';
        return $resultat;
    }
    if (!envoi_formulaire($destinataire, $formulaire, $resultat['valeurs'])) {
        $resultat['statut'] = 503;
        $resultat['message'] = "Le message n'a pas pu être envoyé. Veuillez réessayer plus tard.";
        return $resultat;
    }
    $resultat['succes'] = true;
    unset($_SESSION['csrf'][$id], $_SESSION['csrf_dates'][$id]);
    return $resultat;
}
