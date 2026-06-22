<?php

require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../functions/helpers.php';
require_once __DIR__ . '/../../functions/auth.php';

try {
    require_role(['admin']);
    $id = mongo_id(posted('id'));
    $statut = posted('statut');
    $inscription = collection('inscriptions')->findOne(['_id' => $id]);

    if (!$inscription) {
        throw new RuntimeException('Inscription introuvable.');
    }

    collection('inscriptions')->updateOne(['_id' => $id], ['$set' => ['statut' => $statut]]);

    if ($statut === 'acceptee') {
        collection('sessions')->updateOne(['_id' => $inscription['session']['session_id']], ['$inc' => ['places_occupees' => 1]]);
        collection('notifications')->insertOne([
            'user_id' => $inscription['etudiant']['etudiant_id'],
            'message' => 'Votre inscription a ete acceptee pour ' . ($inscription['session']['titre_formation'] ?? 'la session') . '.',
            'lu' => false,
            'date_creation' => now_bson(),
        ]);
    }

    flash('success', 'Inscription mise a jour.');
    redirect_to('admin');
} catch (Throwable $e) {
    flash('error', $e->getMessage());
    redirect_to('admin');
}
