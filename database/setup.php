<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../functions/helpers.php';

$db = mongo_database();

$db->users->createIndex(['email' => 1], ['unique' => true]);
$db->formations->createIndex(['statut' => 1, 'date_creation' => -1]);
$db->sessions->createIndex(['statut' => 1, 'date_debut' => 1]);
$db->inscriptions->createIndex(['etudiant.etudiant_id' => 1, 'statut' => 1]);
$db->inscriptions->createIndex(['session.session_id' => 1, 'statut' => 1]);
$db->documents->createIndex(['session_id' => 1, 'date_depot' => -1]);
$db->attestations->createIndex(['code_verification' => 1], ['unique' => true]);
$db->articles->createIndex(['statut' => 1, 'date_creation' => -1]);
$db->actualites->createIndex(['date_creation' => -1]);
$db->evenements->createIndex(['statut' => 1, 'date_evenement' => 1]);
$db->messages->createIndex(['statut' => 1, 'date_envoi' => -1]);
$db->notifications->createIndex(['user_id' => 1, 'lu' => 1, 'date_creation' => -1]);

foreach (['users', 'formations', 'sessions', 'articles', 'actualites', 'evenements'] as $collection) {
    $db->{$collection}->deleteMany([]);
}

$adminId = mongo_id();
$formateurId = mongo_id();
$formationId = mongo_id();
$sessionId = mongo_id();
$password = password_hash('password', PASSWORD_DEFAULT);

$db->users->insertMany([
    [
        '_id' => $adminId,
        'nom' => 'Admin',
        'prenom' => 'CFPEMP',
        'email' => 'admin@cfpemp.cd',
        'mot_de_passe' => $password,
        'telephone' => '+243000000000',
        'role' => 'admin',
        'statut' => 'actif',
        'photo_profil' => '',
        'date_creation' => now_bson(),
        'date_modification' => now_bson(),
    ],
    [
        '_id' => $formateurId,
        'nom' => 'Mbuyi',
        'prenom' => 'Patrick',
        'email' => 'formateur@cfpemp.cd',
        'mot_de_passe' => $password,
        'telephone' => '+243000000001',
        'role' => 'formateur',
        'statut' => 'actif',
        'photo_profil' => '',
        'profil_formateur' => [
            'specialites' => ['Marches publics', 'Controle et audit'],
            'biographie' => 'Intervenant specialise dans la passation, le controle et le suivi des marches publics.',
            'cv_url' => '',
        ],
        'date_creation' => now_bson(),
        'date_modification' => now_bson(),
    ],
]);

$db->formations->insertOne([
    '_id' => $formationId,
    'titre' => 'Fondamentaux de la commande publique',
    'description' => 'Formation pratique sur le cadre legal, les procedures, la passation et le suivi des marches publics en RDC.',
    'programme' => ['Cadre institutionnel', 'Preparation du dossier', 'Evaluation des offres', 'Execution et controle'],
    'duree' => '30 heures',
    'statut' => 'publie',
    'image_couverture' => '',
    'formateurs' => [['formateur_id' => $formateurId, 'nom' => 'Mbuyi', 'prenom' => 'Patrick']],
    'date_creation' => now_bson(),
]);

$db->sessions->insertOne([
    '_id' => $sessionId,
    'formation' => ['formation_id' => $formationId, 'titre' => 'Fondamentaux de la commande publique', 'image_couverture' => ''],
    'formateur' => ['formateur_id' => $formateurId, 'nom' => 'Mbuyi', 'prenom' => 'Patrick'],
    'date_debut' => new MongoDB\BSON\UTCDateTime(strtotime('2026-07-13') * 1000),
    'date_fin' => new MongoDB\BSON\UTCDateTime(strtotime('2026-07-24') * 1000),
    'capacite_max' => 20,
    'places_occupees' => 0,
    'statut' => 'ouverte',
    'date_creation' => now_bson(),
]);

$db->articles->insertOne([
    'titre' => 'Pourquoi renforcer les competences en commande publique ?',
    'contenu' => 'La qualite des marches publics depend de la competence des acteurs impliques, de la preparation des dossiers et du respect des procedures.',
    'image' => '',
    'statut' => 'publie',
    'date_creation' => now_bson(),
]);

$db->actualites->insertOne([
    'titre' => 'Ouverture des inscriptions',
    'contenu' => 'Les inscriptions aux prochaines sessions de formation CFPEMP sont ouvertes.',
    'image' => '',
    'date_creation' => now_bson(),
]);

$db->evenements->insertOne([
    'titre' => 'Seminaire sur la reforme des marches publics',
    'description' => 'Rencontre technique autour des exigences de conformite et de performance.',
    'date_evenement' => new MongoDB\BSON\UTCDateTime(strtotime('2026-08-05') * 1000),
    'lieu' => 'Kinshasa',
    'statut' => 'actif',
]);

echo "Base cfpemp initialisee avec succes.\n";
echo "Admin: admin@cfpemp.cd / password\n";
