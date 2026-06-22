<?php $formateurs = collection('users')->find(['role' => 'formateur', 'statut' => 'actif'])->toArray(); ?>
<section class="section">
    <div class="section-title">
        <h1>Equipe pedagogique</h1>
        <p>Formateurs et intervenants rattaches aux formations.</p>
    </div>
    <div class="cards">
        <?php foreach ($formateurs as $formateur): ?>
            <article class="card">
                <p class="tag">Formateur</p>
                <h2><?= e(($formateur['prenom'] ?? '') . ' ' . ($formateur['nom'] ?? '')) ?></h2>
                <p><?= e($formateur['profil_formateur']['biographie'] ?? 'Specialiste en commande publique.') ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>
