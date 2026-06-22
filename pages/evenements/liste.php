<?php $items = collection('evenements')->find(['statut' => ['$ne' => 'archive']], ['sort' => ['date_evenement' => 1]])->toArray(); ?>
<section class="section">
    <div class="section-title"><h1>Evenements</h1><p>Congres, seminaires et sessions speciales.</p></div>
    <div class="cards">
        <?php foreach ($items as $item): ?>
            <article class="card">
                <p class="tag"><?= e(format_date($item['date_evenement'] ?? null)) ?></p>
                <h2><?= e($item['titre'] ?? '') ?></h2>
                <p><?= e($item['description'] ?? '') ?></p>
                <p><strong>Lieu:</strong> <?= e($item['lieu'] ?? '-') ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>
