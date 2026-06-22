<?php $article = isset($_GET['id']) ? collection('articles')->findOne(['_id' => mongo_id($_GET['id']), 'statut' => 'publie']) : null; ?>
<section class="section narrow">
    <?php if (!$article): ?>
        <h1>Article introuvable</h1>
    <?php else: ?>
        <p class="eyebrow"><?= e(format_date($article['date_creation'] ?? null)) ?></p>
        <h1><?= e($article['titre'] ?? '') ?></h1>
        <p><?= nl2br(e($article['contenu'] ?? '')) ?></p>
    <?php endif; ?>
</section>
