<?php

require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../functions/helpers.php';
require_once __DIR__ . '/../../functions/auth.php';

try {
    $email = strtolower(posted('email'));
    if (collection('users')->findOne(['email' => $email])) {
        flash('error', 'Cet email existe deja.');
        redirect_to('inscription');
    }

    register_student([
        'nom' => posted('nom'),
        'prenom' => posted('prenom'),
        'email' => $email,
        'telephone' => posted('telephone'),
        'mot_de_passe' => posted('mot_de_passe'),
    ]);

    flash('success', 'Compte cree. Attendez la validation de l administrateur.');
    redirect_to('compte-attente');
} catch (Throwable $e) {
    flash('error', $e->getMessage());
    redirect_to('inscription');
}
