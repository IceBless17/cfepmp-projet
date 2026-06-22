<?php

require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../functions/helpers.php';
require_once __DIR__ . '/../../functions/auth.php';

try {
    if (login_user(posted('email'), posted('mot_de_passe'))) {
        redirect_to(is_admin() ? 'admin' : 'etudiant');
    }

    if (isset($_SESSION['pending_email'])) {
        unset($_SESSION['pending_email']);
        redirect_to('compte-attente');
    }

    flash('error', 'Identifiants incorrects.');
    redirect_to('connexion');
} catch (Throwable $e) {
    flash('error', $e->getMessage());
    redirect_to('connexion');
}
