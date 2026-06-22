<?php $user = current_user(); ?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(APP_NAME) ?> - Formation en commande publique</title>
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>public/css/style.css">
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= e(url('accueil')) ?>">
        <span class="brand-mark">C</span>
        <span>
            <strong>CFEPMP</strong>
            <small>Commande publique</small>
        </span>
    </a>
    <nav class="nav">
        <a href="<?= e(url('centre')) ?>">Le centre</a>
        <a href="<?= e(url('formations')) ?>">Formations</a>
        <a href="<?= e(url('sessions')) ?>">Sessions</a>
        <a href="<?= e(url('blog')) ?>">Ressources</a>
        <a href="<?= e(url('contact')) ?>">Contact</a>
        <?php if ($user): ?>
            <a href="<?= e(url($user['role'] === 'admin' ? 'admin' : 'etudiant')) ?>">Espace</a>
            <a href="<?= e(BASE_URL) ?>actions/auth/deconnexion.php">Sortir</a>
        <?php else: ?>
            <a class="nav-cta" href="<?= e(url('connexion')) ?>">Connexion</a>
        <?php endif; ?>
    </nav>
</header>

<?php foreach (consume_flash() as $message): ?>
    <div class="flash <?= e($message['type']) ?>"><?= e($message['message']) ?></div>
<?php endforeach; ?>

<main>
