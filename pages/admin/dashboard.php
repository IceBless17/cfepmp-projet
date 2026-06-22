<?php
require_role(['admin']);
$stats = [];
foreach (COLLECTIONS as $name) {
    $stats[$name] = collection($name)->countDocuments();
}
$pendingUsers = collection('users')->find(['statut' => 'en_attente'], ['sort' => ['date_creation' => -1]])->toArray();
$pendingInscriptions = collection('inscriptions')->find(['statut' => 'en_attente'], ['sort' => ['date_demande' => -1]])->toArray();
$manage = $_GET['manage'] ?? 'formations';
$allowedManage = ['users', 'formations', 'sessions', 'articles', 'actualites', 'evenements', 'messages', 'inscriptions'];
$items = in_array($manage, $allowedManage, true) ? collection($manage)->find([], ['sort' => ['_id' => -1], 'limit' => 30])->toArray() : [];
?>
<section class="section dashboard">
    <aside class="side-menu">
        <a class="active" href="<?= e(url('admin')) ?>">Dashboard</a>
        <?php foreach ($allowedManage as $entry): ?>
            <a href="<?= e(url('admin', ['manage' => $entry])) ?>"><?= e(ucfirst($entry)) ?></a>
        <?php endforeach; ?>
    </aside>
    <div>
        <p class="eyebrow">Administration</p>
        <h1>Pilotage CFPEMP</h1>
        <div class="stats">
            <?php foreach ($stats as $name => $count): ?>
                <article><span><?= e((string) $count) ?></span><strong><?= e($name) ?></strong></article>
            <?php endforeach; ?>
        </div>

        <h2>Comptes en attente</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nom</th><th>Email</th><th>Action</th></tr></thead>
                <tbody>
                <?php foreach ($pendingUsers as $account): ?>
                    <tr>
                        <td><?= e(($account['prenom'] ?? '') . ' ' . ($account['nom'] ?? '')) ?></td>
                        <td><?= e($account['email'] ?? '') ?></td>
                        <td>
                            <form method="post" action="actions/admin/statut-user.php">
                                <input type="hidden" name="id" value="<?= e((string) $account['_id']) ?>">
                                <input type="hidden" name="statut" value="actif">
                                <button class="button tiny">Valider</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <h2>Inscriptions en attente</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Etudiant</th><th>Session</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($pendingInscriptions as $row): ?>
                    <tr>
                        <td><?= e(($row['etudiant']['prenom'] ?? '') . ' ' . ($row['etudiant']['nom'] ?? '')) ?></td>
                        <td><?= e($row['session']['titre_formation'] ?? '') ?></td>
                        <td class="inline-actions">
                            <form method="post" action="actions/admin/statut-inscription.php">
                                <input type="hidden" name="id" value="<?= e((string) $row['_id']) ?>">
                                <input type="hidden" name="statut" value="acceptee">
                                <button class="button tiny">Accepter</button>
                            </form>
                            <form method="post" action="actions/admin/statut-inscription.php">
                                <input type="hidden" name="id" value="<?= e((string) $row['_id']) ?>">
                                <input type="hidden" name="statut" value="refusee">
                                <button class="button tiny secondary">Refuser</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="section-title">
            <h2>Gestion: <?= e($manage) ?></h2>
            <?php if ($manage !== 'messages' && $manage !== 'inscriptions'): ?>
                <a class="button small" href="<?= e(url('admin', ['manage' => $manage, 'new' => 1])) ?>">Ajouter</a>
            <?php endif; ?>
        </div>

        <?php if (isset($_GET['new']) && $manage !== 'messages' && $manage !== 'inscriptions'): ?>
            <?php require __DIR__ . '/formulaire-generique.php'; ?>
        <?php endif; ?>

        <div class="table-wrap">
            <table>
                <thead><tr><th>Titre / Nom</th><th>Statut</th><th>Date</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= e($item['titre'] ?? $item['email'] ?? $item['sujet'] ?? 'Element') ?></td>
                        <td><span class="status"><?= e($item['statut'] ?? $item['role'] ?? '-') ?></span></td>
                        <td><?= e(format_date($item['date_creation'] ?? $item['date_envoi'] ?? $item['date_demande'] ?? null)) ?></td>
                        <td>
                            <?php if ($manage !== 'messages' && $manage !== 'inscriptions'): ?>
                                <form method="post" action="actions/admin/supprimer.php" onsubmit="return confirm('Supprimer cet element ?')">
                                    <input type="hidden" name="collection" value="<?= e($manage) ?>">
                                    <input type="hidden" name="id" value="<?= e((string) $item['_id']) ?>">
                                    <button class="button tiny secondary">Supprimer</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
