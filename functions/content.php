<?php

function find_published_formations(int $limit = 0): array
{
    $options = ['sort' => ['date_creation' => -1]];
    if ($limit > 0) {
        $options['limit'] = $limit;
    }

    return collection('formations')->find(['statut' => 'publie'], $options)->toArray();
}

function find_open_sessions(int $limit = 0): array
{
    $options = ['sort' => ['date_debut' => 1]];
    if ($limit > 0) {
        $options['limit'] = $limit;
    }

    return collection('sessions')->find(['statut' => ['$in' => ['planifiee', 'ouverte']]], $options)->toArray();
}

function find_recent(string $collection, array $filter = [], int $limit = 6): array
{
    return collection($collection)->find($filter, ['sort' => ['date_creation' => -1], 'limit' => $limit])->toArray();
}

function user_can_access_session_documents(string $sessionId): bool
{
    $user = current_user();
    if (!$user) {
        return false;
    }

    if (in_array($user['role'], ['admin', 'formateur'], true)) {
        return true;
    }

    $inscription = collection('inscriptions')->findOne([
        'etudiant.etudiant_id' => mongo_id($user['id']),
        'session.session_id' => mongo_id($sessionId),
        'statut' => 'acceptee',
    ]);

    return $inscription !== null;
}
