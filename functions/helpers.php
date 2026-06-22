<?php

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $page, array $params = []): string
{
    $params = array_merge(['page' => $page], $params);
    return BASE_URL . 'index.php?' . http_build_query($params);
}

function redirect_to(string $page, array $params = []): never
{
    header('Location: ' . url($page, $params));
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function consume_flash(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

function posted(string $key, string $default = ''): string
{
    return trim((string) ($_POST[$key] ?? $default));
}

function now_bson(): MongoDB\BSON\UTCDateTime
{
    return new MongoDB\BSON\UTCDateTime((int) (microtime(true) * 1000));
}

function format_date($value): string
{
    if ($value instanceof MongoDB\BSON\UTCDateTime) {
        return $value->toDateTime()->format('d/m/Y');
    }

    if ($value instanceof DateTimeInterface) {
        return $value->format('d/m/Y');
    }

    return $value ? date('d/m/Y', strtotime((string) $value)) : '-';
}

function excerpt(?string $text, int $length = 150): string
{
    if ($text === null) {
        return '';
    }
    
    $text = trim(strip_tags((string) $text));
    if (mb_strlen($text) <= $length) {
        return $text;
    }

    return mb_substr($text, 0, $length - 1) . '...';
}

function require_role(array $roles): void
{
    if (!is_logged_in() || !in_array(current_user()['role'] ?? '', $roles, true)) {
        flash('error', 'Acces reserve.');
        redirect_to('connexion');
    }
}
