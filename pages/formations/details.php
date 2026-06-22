<?php
$formation = isset($_GET['id']) ? collection('formations')->findOne(['_id' => mongo_id($_GET['id'])]) : null;
if (!$formation) {
    echo '<section class="section narrow"><h1>Formation introuvable</h1></section>';
    return;
}
$sessions = collection('sessions')->find(['formation.formation_id' => $formation['_id']], ['sort' => ['date_debut' => 1]])->toArray();
?>
<section class="section narrow">
    <p class="eyebrow">Formation</p>
    <h1><?= e($formation['titre'] ?? '') ?></h1>
    <p><?= e($formation['description'] ?? '') ?></p>
    <h2>Programme</h2>
    <ul>
        <?php foreach (($formation['programme'] ?? []) as $module): ?>
            <li><?= e($module) ?></li>
        <?php endforeach; ?>
    </ul>
    <h2>Sessions liees</h2>
    <?php foreach ($sessions as $session): ?>
        <p><a href="<?= e(url('session', ['id' => (string) $session['_id']])) ?>"><?= e(format_date($session['date_debut'] ?? null)) ?> - <?= e($session['statut'] ?? '') ?></a></p>
    <?php endforeach; ?>
</section>
