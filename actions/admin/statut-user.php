<?php

require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../functions/helpers.php';
require_once __DIR__ . '/../../functions/auth.php';

try {
    require_role(['admin']);
    collection('users')->updateOne(['_id' => mongo_id(posted('id'))], ['$set' => ['statut' => posted('statut'), 'date_modification' => now_bson()]]);
    flash('success', 'Statut utilisateur mis a jour.');
    redirect_to('admin');
} catch (Throwable $e) {
    flash('error', $e->getMessage());
    redirect_to('admin');
}
