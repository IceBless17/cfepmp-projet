<?php
require_role(['etudiant', 'admin']);
$user = current_user();
$attestations = collection('attestations')->find(['etudiant_id' => mongo_id($user['id'])], ['sort' => ['date_generation' => -1]])->toArray();
?>
<section class="section dashboard">
    <aside class="side-menu">
        <a href="<?= e(url('etudiant')) ?>">Tableau de bord</a>
        <a href="<?= e(url('etudiant-documents')) ?>">Documents</a>
        <a class="active" href="<?= e(url('etudiant-attestations')) ?>">Attestations</a>
        <a href="<?= e(url('etudiant-notifications')) ?>">Notifications</a>
    </aside>
    <div>
        <h1>Attestations</h1>
        <?php foreach ($attestations as $attestation): ?>
            <article class="card">
                <h2>Code <?= e($attestation['code_verification'] ?? '') ?></h2>
                <p>Generee le <?= e(format_date($attestation['date_generation'] ?? null)) ?></p>
                <a href="<?= e($attestation['chemin_fichier'] ?? '#') ?>">Telecharger</a>
            </article>
        <?php endforeach; ?>
    </div>
</section>
