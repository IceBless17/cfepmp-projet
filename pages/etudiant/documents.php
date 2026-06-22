<?php
require_role(['etudiant', 'formateur', 'admin']);
$user = current_user();
$accepted = collection('inscriptions')->find([
    'etudiant.etudiant_id' => mongo_id($user['id']),
    'statut' => 'acceptee',
])->toArray();
$sessionIds = array_map(fn($i) => $i['session']['session_id'], $accepted);
$documents = $sessionIds ? collection('documents')->find(['session_id' => ['$in' => $sessionIds]], ['sort' => ['date_depot' => -1]])->toArray() : [];
?>
<section class="section dashboard">
    <aside class="side-menu">
        <a href="<?= e(url('etudiant')) ?>">Tableau de bord</a>
        <a class="active" href="<?= e(url('etudiant-documents')) ?>">Documents</a>
        <a href="<?= e(url('etudiant-attestations')) ?>">Attestations</a>
        <a href="<?= e(url('etudiant-notifications')) ?>">Notifications</a>
    </aside>
    <div>
        <h1>Documents pedagogiques</h1>
        <div class="cards">
            <?php foreach ($documents as $document): ?>
                <article class="card">
                    <p class="tag"><?= e($document['type_mime'] ?? 'document') ?></p>
                    <h2><?= e($document['titre'] ?? '') ?></h2>
                    <a href="<?= e($document['chemin_fichier'] ?? '#') ?>">Telecharger</a>
                </article>
            <?php endforeach; ?>
            <?php if (!$documents): ?><p class="empty">Aucun document disponible.</p><?php endif; ?>
        </div>
    </div>
</section>
