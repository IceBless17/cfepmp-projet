<?php
$formations = find_published_formations(3);
$sessions = find_open_sessions(3);
$articles = find_recent('articles', ['statut' => 'publie'], 3);
?>
<section class="hero">
    <div class="hero-copy">
        <p class="eyebrow">Centre congolais specialise</p>
        <h1>Former les acteurs de la commande publique avec rigueur et pratique.</h1>
        <p>Le CFEPMP accompagne agents publics, entreprises, consultants et etudiants dans la maitrise des marches publics en RDC.</p>
        <div class="hero-actions">
            <a class="button" href="<?= e(url('formations')) ?>">Voir les formations</a>
            <a class="button secondary" href="<?= e(url('inscription')) ?>">Creer un compte</a>
        </div>
    </div>
    <div class="hero-panel">
        <span>Base MongoDB</span>
        <strong>cfepmp</strong>
        <p>Collections: users, formations, sessions, inscriptions, documents, attestations, articles, actualites, evenements, messages, notifications.</p>
    </div>
</section>

<section class="section grid-3">
    <article>
        <h2>Formations en presentiel</h2>
        <p>Sessions interactives dans des salles modernes a Kinshasa, avec cas pratiques et encadrement.</p>
    </article>
    <article>
        <h2>Formations en ligne</h2>
        <p>Acces aux contenus, visioconferences, documents pedagogiques et certification identique.</p>
    </article>
    <article>
        <h2>Espace etudiant</h2>
        <p>Documents, notifications, suivi d'inscription et attestations accessibles apres validation.</p>
    </article>
</section>

<section class="section">
    <div class="section-title">
        <h2>Formations publiees</h2>
        <a href="<?= e(url('formations')) ?>">Tout voir</a>
    </div>
    <div class="cards">
        <?php foreach ($formations as $formation): ?>
            <article class="card">
                <p class="tag"><?= e($formation['duree'] ?? 'Formation') ?></p>
                <h3><?= e($formation['titre'] ?? '') ?></h3>
                <p><?= e(excerpt($formation['description'] ?? '')) ?></p>
                <a href="<?= e(url('formation', ['id' => (string) $formation['_id']])) ?>">Details</a>
            </article>
        <?php endforeach; ?>
        <?php if (!$formations): ?><p class="empty">Aucune formation publiee pour le moment.</p><?php endif; ?>
    </div>
</section>

<section class="section muted-band">
    <div class="section-title">
        <h2>Sessions ouvertes</h2>
        <a href="<?= e(url('sessions')) ?>">Calendrier</a>
    </div>
    <div class="cards">
        <?php foreach ($sessions as $session): ?>
            <article class="card">
                <p class="tag"><?= e($session['statut'] ?? '') ?></p>
                <h3><?= e($session['formation']['titre'] ?? 'Session') ?></h3>
                <p>Debut: <?= e(format_date($session['date_debut'] ?? null)) ?> - Capacite: <?= e((string) ($session['capacite_max'] ?? '-')) ?></p>
                <a href="<?= e(url('session', ['id' => (string) $session['_id']])) ?>">Consulter</a>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="section">
    <div class="section-title">
        <h2>Ressources recentes</h2>
        <a href="<?= e(url('blog')) ?>">Blog</a>
    </div>
    <div class="cards">
        <?php foreach ($articles as $article): ?>
            <article class="card">
                <p class="tag">Article</p>
                <h3><?= e($article['titre'] ?? '') ?></h3>
                <p><?= e(excerpt($article['contenu'] ?? '')) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>
