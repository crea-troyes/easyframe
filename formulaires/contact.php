<?php
// Ce fichier est chargé uniquement par le point d'entrée du framework.
if (!defined('EASYFRAME_CHARGE')) {
    http_response_code(403);
    exit;
}

// Un seul tableau, utilisé pour afficher ET vérifier le formulaire côté serveur.
$arrayForm = [
    'info' => [
        'id' => 'formContact',
        'class' => 'top30',
        'confirmation' => 'Votre message a bien été transmis. Merci !',
        'action' => url('contact'),
    ],
    'nom' => ['input' => [
        'type' => 'text', 'name' => 'nom', 'label' => 'Votre nom',
        'verif' => 'obligatoire', 'maxlength' => 100, 'autocomplete' => 'name',
    ]],
    'email' => ['input' => [
        'type' => 'email', 'name' => 'email', 'label' => 'Votre adresse e-mail',
        'verif' => 'mail', 'maxlength' => 254, 'autocomplete' => 'email',
    ]],
    'message' => ['textarea' => [
        'name' => 'message', 'label' => 'Votre message',
        'verif' => 'obligatoire', 'maxlength' => 5000, 'row' => 8,
    ]],
    'envoyer' => ['submit' => ['text' => 'Envoyer le message', 'class' => 'primary']],
];
