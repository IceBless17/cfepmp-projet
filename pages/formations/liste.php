<?php $formations = find_published_formations(); ?>
<section class="section">
    <div class="section-title">
        <h1>Catalogue des formations</h1>
        <p>Programmes publies par le CFEPMP.</p>
    </div>
    <div class="cards">
        <?php foreach ($formations as $formation): ?>
            <article class="card">
                <p class="tag"><?= e($formation['statut'] ?? '') ?></p>
                <h2><?= e($formation['titre'] ?? '') ?></h2>
                <p><?= e(excerpt($formation['description'] ?? '', 220)) ?></p>
                <p><strong>Duree:</strong> <?= e($formation['duree'] ?? '-') ?></p>
                <a class="button small" href="<?= e(url('formation', ['id' => (string) $formation['_id']])) ?>">Lire</a>
            </article>
        <?php endforeach; ?>
    </div>
</section>
