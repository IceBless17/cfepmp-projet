<?php $sessions = find_open_sessions(); ?>
<section class="section">
    <div class="section-title">
        <h1>Sessions de formation</h1>
        <p>Calendrier des sessions planifiees et ouvertes.</p>
    </div>
    <div class="cards">
        <?php foreach ($sessions as $session): ?>
            <article class="card">
                <p class="tag"><?= e($session['statut'] ?? '') ?></p>
                <h2><?= e($session['formation']['titre'] ?? 'Session') ?></h2>
                <p>Du <?= e(format_date($session['date_debut'] ?? null)) ?> au <?= e(format_date($session['date_fin'] ?? null)) ?></p>
                <p><?= e((string) ($session['places_occupees'] ?? 0)) ?>/<?= e((string) ($session['capacite_max'] ?? 0)) ?> places occupees</p>
                <a class="button small" href="<?= e(url('session', ['id' => (string) $session['_id']])) ?>">Details</a>
            </article>
        <?php endforeach; ?>
    </div>
</section>
