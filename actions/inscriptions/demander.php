<?php

require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../functions/helpers.php';
require_once __DIR__ . '/../../functions/auth.php';

try {
    require_role(['etudiant']);
    $user = current_user();
    $session = collection('sessions')->findOne(['_id' => mongo_id(posted('session_id')), 'statut' => 'ouverte']);

    if (!$session) {
        flash('error', 'Session non ouverte.');
        redirect_to('sessions');
    }

    $active = collection('inscriptions')->findOne([
        'etudiant.etudiant_id' => mongo_id($user['id']),
        'statut' => ['$in' => ['en_attente', 'acceptee']],
    ]);

    if ($active) {
        flash('error', 'Vous avez deja une demande ou inscription active.');
        redirect_to('etudiant');
    }

    collection('inscriptions')->insertOne([
        'etudiant' => [
            'etudiant_id' => mongo_id($user['id']),
            'nom' => $user['nom'],
            'prenom' => $user['prenom'],
            'email' => $user['email'],
        ],
        'session' => [
            'session_id' => $session['_id'],
            'titre_formation' => $session['formation']['titre'] ?? 'Formation',
            'date_debut' => $session['date_debut'] ?? null,
        ],
        'date_demande' => now_bson(),
        'statut' => 'en_attente',
        'motif_refus' => '',
    ]);

    flash('success', 'Demande envoyee.');
    redirect_to('etudiant');
} catch (Throwable $e) {
    flash('error', $e->getMessage());
    redirect_to('sessions');
}
