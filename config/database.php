<?php

function mongo_database()
{
    static $database = null;

    if ($database !== null) {
        return $database;
    }

    if (!class_exists(MongoDB\Client::class)) {
        $autoload = __DIR__ . '/../vendor/autoload.php';
        if (file_exists($autoload)) {
            require_once $autoload;
        }
    }

    if (!class_exists(MongoDB\Client::class)) {
        throw new RuntimeException('La dependance mongodb/mongodb est absente. Executez composer install apres avoir active l extension PHP mongodb.');
    }

    $client = new MongoDB\Client(MONGO_URI);
    $database = $client->selectDatabase(MONGO_DATABASE);

    return $database;
}

function collection(string $name)
{
    return mongo_database()->selectCollection($name);
}

function mongo_id(?string $id = null)
{
    if ($id === null || $id === '') {
        return new MongoDB\BSON\ObjectId();
    }

    return new MongoDB\BSON\ObjectId($id);
}
