<?php $items = find_recent('actualites', [], 24); ?>
<section class="section">
    <div class="section-title"><h1>Actualites</h1><p>Informations recentes du centre.</p></div>
    <div class="cards">
        <?php foreach ($items as $item): ?>
            <article class="card">
                <p class="tag"><?= e(format_date($item['date_creation'] ?? null)) ?></p>
                <h2><?= e($item['titre'] ?? '') ?></h2>
                <p><?= e(excerpt($item['contenu'] ?? '', 180)) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>
