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

    $doc = ['date_creation' => now_bson(), 'date_modification' => now_bson()];

    if ($name === 'formations') {
        $doc += [
            'titre' => posted('titre'),
            'description' => posted('description'),
            'programme' => array_values(array_filter(array_map('trim', explode("\n", posted('programme'))))),
            'duree' => posted('duree'),
            'statut' => posted('statut', 'brouillon'),
            'image_couverture' => '',
        ];
    } elseif ($name === 'sessions') {
        $doc += [
            'formation' => ['formation_id' => mongo_id(posted('formation_id')), 'titre' => posted('titre'), 'image_couverture' => ''],
            'formateur' => null,
            'date_debut' => new MongoDB\BSON\UTCDateTime(strtotime(posted('date_debut')) * 1000),
            'date_fin' => new MongoDB\BSON\UTCDateTime(strtotime(posted('date_fin')) * 1000),
            'capacite_max' => (int) posted('capacite_max', '20'),
            'places_occupees' => 0,
            'statut' => posted('statut', 'planifiee'),
        ];
    } elseif ($name === 'articles') {
        $doc += ['titre' => posted('titre'), 'contenu' => posted('contenu'), 'image' => '', 'statut' => posted('statut', 'brouillon')];
    } elseif ($name === 'actualites') {
        $doc += ['titre' => posted('titre'), 'contenu' => posted('contenu'), 'image' => ''];
    } elseif ($name === 'evenements') {
        $doc += [
            'titre' => posted('titre'),
            'description' => posted('description'),
            'date_evenement' => new MongoDB\BSON\UTCDateTime(strtotime(posted('date_evenement')) * 1000),
            'lieu' => posted('lieu'),
            'statut' => posted('statut', 'actif'),
        ];
    } elseif ($name === 'users') {
        $doc += [
            'nom' => posted('nom'),
            'prenom' => posted('prenom'),
            'email' => strtolower(posted('email')),
            'mot_de_passe' => password_hash(posted('mot_de_passe'), PASSWORD_DEFAULT),
            'telephone' => '',
            'role' => posted('role', 'etudiant'),
            'statut' => posted('statut', 'actif'),
            'photo_profil' => '',
        ];
    }

    collection($name)->insertOne($doc);
    flash('success', 'Element enregistre.');
    redirect_to('admin', ['manage' => $name]);
} catch (Throwable $e) {
    flash('error', $e->getMessage());
    redirect_to('admin');
}
