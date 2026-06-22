<?php

require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/collections.php';
require_once __DIR__ . '/../../functions/helpers.php';
require_once __DIR__ . '/../../functions/auth.php';

try {
    require_role(['admin']);
    $name = posted('collection');
    if (!in_array($name, COLLECTIONS, true)) {
        throw new RuntimeException('Collection non autorisee.');
    }

    collection($name)->deleteOne(['_id' => mongo_id(posted('id'))]);
    flash('success', 'Element supprime.');
    redirect_to('admin', ['manage' => $name]);
} catch (Throwable $e) {
    flash('error', $e->getMessage());
    redirect_to('admin');
}
