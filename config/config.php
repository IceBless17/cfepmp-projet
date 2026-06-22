<?php

const APP_NAME = 'CFEPMP';
const APP_FULL_NAME = 'Centre de Formation, d\'Etudes, de Perfectionnement et de Mise a niveau en Commande Publique';

$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
if ($scriptDir === '.' || $scriptDir === '/') {
    $scriptDir = '';
}

define('BASE_URL', ($scriptDir === '' ? '/' : $scriptDir . '/'));

const MONGO_URI = 'mongodb://127.0.0.1:27017';
const MONGO_DATABASE = 'cfepmp';
const ITEMS_PER_PAGE = 6;

date_default_timezone_set('Africa/Kinshasa');
