<?php

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function is_admin(): bool
{
    return (current_user()['role'] ?? '') === 'admin';
}

function login_user(string $email, string $password): bool
{
    $user = collection('users')->findOne(['email' => strtolower($email)]);

    if (!$user || !password_verify($password, $user['mot_de_passe'] ?? '')) {
        return false;
    }

    if (($user['statut'] ?? 'en_attente') !== 'actif') {
        $_SESSION['pending_email'] = $email;
        return false;
    }

    $_SESSION['user'] = [
        'id' => (string) $user['_id'],
        'nom' => $user['nom'] ?? '',
        'prenom' => $user['prenom'] ?? '',
        'email' => $user['email'] ?? '',
        'role' => $user['role'] ?? 'etudiant',
        'statut' => $user['statut'] ?? 'actif',
    ];

    return true;
}

function register_student(array $data): void
{
    collection('users')->insertOne([
        'nom' => $data['nom'],
        'prenom' => $data['prenom'],
        'email' => strtolower($data['email']),
        'mot_de_passe' => password_hash($data['mot_de_passe'], PASSWORD_DEFAULT),
        'telephone' => $data['telephone'] ?? '',
        'role' => 'etudiant',
        'statut' => 'en_attente',
        'photo_profil' => '',
        'date_creation' => now_bson(),
        'date_modification' => now_bson(),
    ]);
}

function logout_user(): void
{
    unset($_SESSION['user']);
}
