<?php
// Ce fichier est chargé uniquement par le point d'entrée du framework.
if (!defined('EASYFRAME_CHARGE')) {
    http_response_code(403);
    exit;
}

// Le même tableau conserve les types historiques : input, select, checkbox,
// radio, textarea et submit. Les formulaires utilisent POST uniquement.
function formulaire($arrayForm, $pageSecure, $resultat = []) {
    demarrer_session();
    $info = $arrayForm['info'];
    $id = $info['id'];
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && !empty($_SESSION['formulaires_envoyes'][$id])) {
        unset($_SESSION['formulaires_envoyes'][$id]);
        echo '<div class="alert alert-success" role="status">' . e($info['confirmation'] ?? 'Formulaire envoyé !') . '</div>';
        return;
    }
    if (!is_string($_SESSION['csrf'][$id] ?? null) || strlen($_SESSION['csrf'][$id]) !== 64
        || !is_int($_SESSION['csrf_dates'][$id] ?? null) || $_SESSION['csrf_dates'][$id] > time()
        || time() - $_SESSION['csrf_dates'][$id] > 3600) {
        $_SESSION['csrf'][$id] = bin2hex(random_bytes(32));
        $_SESSION['csrf_dates'][$id] = time();
    }
    $erreurs = $resultat['erreurs'] ?? [];
    $valeurs = $resultat['valeurs'] ?? [];
    if (!empty($resultat['message'])) {
        echo '<div class="alert alert-danger" role="alert">' . e($resultat['message']) . '</div>';
    }
    echo '<form method="post" action="' . e($info['action'] ?? url($pageSecure)) . '" class="row g-3 easyframe-form ' . e($info['class'] ?? '') . '" id="' . e($id) . '">';
    echo '<p class="col-12 mb-0">Les champs marqués d’un * sont obligatoires.</p>';
    foreach ($arrayForm as $cle => $definition) {
        if ($cle === 'info') {
            continue;
        }
        $type = key($definition);
        $champ = $definition[$type];
        if ($type === 'submit') {
            echo '<div class="col-12"><button class="btn btn-' . e($champ['class'] ?? 'primary') . '" type="submit">' . e($champ['text'] ?? 'Envoyer') . '</button></div>';
            continue;
        }
        $nom = $champ['name'];
        $champId = $id . '-' . $nom;
        $regle = (string) ($champ['verif'] ?? '');
        $requis = $regle !== '' && $regle !== 'no';
        $erreur = $erreurs[$nom] ?? '';
        $valeur = $valeurs[$nom] ?? ($champ['value'] ?? '');
        if (($champ['type'] ?? '') === 'password') {
            $valeur = ''; // Ne jamais réafficher un mot de passe.
        }
        $description = [];
        if (!empty($champ['help'])) {
            $description[] = $champId . '-aide';
        }
        if ($erreur !== '') {
            $description[] = $champId . '-erreur';
        }
        $aria = ($description ? ' aria-describedby="' . e(implode(' ', $description)) . '"' : '')
            . ($erreur !== '' ? ' aria-invalid="true"' : '');
        $label = e($champ['label'] ?? $nom) . ($requis ? ' *' : '');
        $groupe = in_array($type, ['checkbox', 'radio'], true);
        echo '<' . ($groupe ? 'fieldset' : 'div') . ' class="col-12 ' . e($champ['class'] ?? '') . '"' . ($groupe ? $aria : '') . '>';
        echo $groupe ? '<legend class="fs-6">' . $label . '</legend>' : '';
        if (!$groupe && ($champ['type'] ?? '') !== 'hidden') {
            echo '<label class="form-label" for="' . e($champId) . '">' . $label . '</label>';
        }
        $attributs = ' id="' . e($champId) . '" name="' . e($nom) . '"' . $aria
            . ($requis && ($champ['type'] ?? '') !== 'hidden' ? ' required' : '');
        $classe = $erreur !== '' ? ' is-invalid' : '';
        if ($type === 'input' || $type === 'textarea') {
            if ($type === 'textarea' || in_array($champ['type'] ?? 'text', ['text', 'search', 'url', 'tel', 'email', 'password'], true)) {
                $attributs .= ' maxlength="' . e($champ['maxlength'] ?? 5000) . '"';
            }
            if (!empty($champ['placeholder'])) {
                $attributs .= ' placeholder="' . e($champ['placeholder']) . '"';
            }
            if (!empty($champ['autocomplete'])) {
                $attributs .= ' autocomplete="' . e($champ['autocomplete']) . '"';
            }
        }
        switch ($type) {
            case 'input':
                echo '<input type="' . e($champ['type'] ?? 'text') . '" value="' . e($valeur) . '" class="form-control' . $classe . '"' . $attributs . '>';
                break;
            case 'textarea':
                echo '<textarea class="form-control' . $classe . '" rows="' . e($champ['row'] ?? 6) . '"' . $attributs . '>' . e($valeur) . '</textarea>';
                break;
            case 'select':
                $selection = $valeurs[$nom] ?? ($champ['selected'] ?? '');
                echo '<select class="form-select' . $classe . '"' . $attributs . '>';
                foreach ($champ['option'] as $option => $texte) {
                    echo '<option value="' . e($option) . '"' . ((string) $selection === (string) $option ? ' selected' : '') . '>' . e($texte) . '</option>';
                }
                echo '</select>';
                break;
            case 'checkbox':
            case 'radio':
                $numero = 0;
                foreach ($champ['input'] as $option => $texte) {
                    $option = (string) $option;
                    $choix = str_replace(',checked', '', $option);
                    $optionId = $champId . '-' . ++$numero;
                    if ($type === 'checkbox') {
                        $coche = array_key_exists($nom, $valeurs)
                            ? in_array($choix, $valeurs[$nom], true)
                            : str_ends_with($option, ',checked');
                    } else {
                        $coche = (string) ($valeurs[$nom] ?? ($champ['checked'] ?? '')) === $choix;
                    }
                    // Checkbox : règle de groupe vérifiée sur le serveur, sans
                    // rendre chaque case obligatoire dans le navigateur.
                    echo '<div class="form-check"><input class="form-check-input' . $classe . '" type="' . $type . '" id="' . e($optionId) . '" name="' . e($nom) . ($type === 'checkbox' ? '[]' : '') . '" value="' . e($choix) . '"' . ($coche ? ' checked' : '') . ($type === 'radio' && $requis ? ' required' : '') . $aria . '>';
                    echo '<label class="form-check-label" for="' . e($optionId) . '">' . e($texte) . '</label></div>';
                }
                break;
        }
        if (!empty($champ['help'])) {
            echo '<p class="form-text" id="' . e($champId . '-aide') . '">' . e($champ['help']) . '</p>';
        }
        if ($erreur !== '') {
            echo '<p class="invalid-feedback d-block" id="' . e($champId . '-erreur') . '">' . e($erreur) . '</p>';
        }
        echo '</' . ($groupe ? 'fieldset' : 'div') . '>';
    }
    echo '<div class="form-piege" aria-hidden="true"><label for="' . e($id . '-website') . '">Laisser vide</label><input id="' . e($id . '-website') . '" type="text" name="website" tabindex="-1" autocomplete="off"></div>';
    echo '<input type="hidden" name="send" value="' . e($id) . '">';
    echo '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf'][$id]) . '"></form>';
}
