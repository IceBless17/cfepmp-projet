<?php
$session = isset($_GET['id']) ? collection('sessions')->findOne(['_id' => mongo_id($_GET['id'])]) : null;
if (!$session) {
    echo '<section class="section narrow"><h1>Session introuvable</h1></section>';
    return;
}
?>
<section class="section narrow">
    <p class="eyebrow">Session <?= e($session['statut'] ?? '') ?></p>
    <h1><?= e($session['formation']['titre'] ?? 'Formation') ?></h1>
    <p>Debut: <?= e(format_date($session['date_debut'] ?? null)) ?> - Fin: <?= e(format_date($session['date_fin'] ?? null)) ?></p>
    <p>Capacite: <?= e((string) ($session['capacite_max'] ?? 0)) ?> places.</p>
    <?php if (($session['statut'] ?? '') === 'ouverte'): ?>
        <?php if (is_logged_in()): ?>
            <form method="post" action="actions/inscriptions/demander.php">
                <input type="hidden" name="session_id" value="<?= e((string) $session['_id']) ?>">
                <button class="button" type="submit">Demander l'inscription</button>
            </form>
        <?php else: ?>
            <a class="button" href="<?= e(url('connexion')) ?>">Se connecter pour s'inscrire</a>
        <?php endif; ?>
    <?php else: ?>
        <p class="notice">Les inscriptions ne sont pas ouvertes pour cette session.</p>
    <?php endif; ?>
</section>
