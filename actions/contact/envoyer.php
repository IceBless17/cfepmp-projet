<?php

require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../functions/helpers.php';
require_once __DIR__ . '/../../functions/auth.php';

try {
    $user = current_user();
    collection('messages')->insertOne([
        'expediteur' => $user ? ['user_id' => mongo_id($user['id']), 'email' => $user['email']] : ['nom' => posted('nom'), 'email' => posted('email')],
        'sujet' => posted('sujet'),
        'contenu' => posted('message'),
        'statut' => 'non_lu',
        'date_envoi' => now_bson(),
    ]);

    flash('success', 'Message envoye.');
    redirect_to('contact');
} catch (Throwable $e) {
    flash('error', $e->getMessage());
    redirect_to('contact');
}
