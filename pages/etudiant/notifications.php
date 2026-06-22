<?php
require_role(['etudiant', 'formateur', 'admin']);
$user = current_user();
$notifications = collection('notifications')->find(['user_id' => mongo_id($user['id'])], ['sort' => ['date_creation' => -1]])->toArray();
?>
<section class="section dashboard">
    <aside class="side-menu">
        <a href="<?= e(url('etudiant')) ?>">Tableau de bord</a>
        <a href="<?= e(url('etudiant-documents')) ?>">Documents</a>
        <a href="<?= e(url('etudiant-attestations')) ?>">Attestations</a>
        <a class="active" href="<?= e(url('etudiant-notifications')) ?>">Notifications</a>
    </aside>
    <div>
        <h1>Notifications</h1>
        <?php foreach ($notifications as $notification): ?>
            <p class="notice"><?= e($notification['message'] ?? '') ?></p>
        <?php endforeach; ?>
    </div>
</section>
