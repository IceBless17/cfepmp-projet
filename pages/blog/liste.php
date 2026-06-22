<?php $articles = find_recent('articles', ['statut' => 'publie'], 24); ?>
<section class="section">
    <div class="section-title">
        <h1>Blog et ressources</h1>
        <p>Analyses, etudes et actualites de reference.</p>
    </div>
    <div class="cards">
        <?php foreach ($articles as $article): ?>
            <article class="card">
                <p class="tag"><?= e(format_date($article['date_creation'] ?? null)) ?></p>
                <h2><?= e($article['titre'] ?? '') ?></h2>
                <p><?= e(excerpt($article['contenu'] ?? '', 180)) ?></p>
                <a href="<?= e(url('article', ['id' => (string) $article['_id']])) ?>">Lire</a>
            </article>
        <?php endforeach; ?>
    </div>
</section>
