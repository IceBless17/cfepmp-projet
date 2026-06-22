<?php
require_role(['etudiant', 'formateur', 'admin']);
$user = current_user();
$inscriptions = collection('inscriptions')->find(['etudiant.etudiant_id' => mongo_id($user['id'])], ['sort' => ['date_demande' => -1]])->toArray();
?>
<section class="section dashboard">
    <aside class="side-menu">
        <a class="active" href="<?= e(url('etudiant')) ?>">Tableau de bord</a>
        <a href="<?= e(url('etudiant-documents')) ?>">Documents</a>
        <a href="<?= e(url('etudiant-attestations')) ?>">Attestations</a>
        <a href="<?= e(url('etudiant-notifications')) ?>">Notifications</a>
    </aside>
    <div>
        <p class="eyebrow">Espace etudiant</p>
        <h1>Bonjour <?= e($user['prenom']) ?>.</h1>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Formation</th><th>Date</th><th>Statut</th></tr></thead>
                <tbody>
                <?php foreach ($inscriptions as $inscription): ?>
                    <tr>
                        <td><?= e($inscription['session']['titre_formation'] ?? '') ?></td>
                        <td><?= e(format_date($inscription['date_demande'] ?? null)) ?></td>
                        <td><span class="status"><?= e($inscription['statut'] ?? '') ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
