<form class="form admin-form" method="post" action="actions/admin/enregistrer.php">
    <input type="hidden" name="collection" value="<?= e($manage) ?>">

    <?php if ($manage === 'formations'): ?>
        <label>Titre<input name="titre" required></label>
        <label>Description<textarea name="description" rows="4" required></textarea></label>
        <label>Programme (une ligne par module)<textarea name="programme" rows="5"></textarea></label>
        <label>Duree<input name="duree" placeholder="30 heures"></label>
        <label>Statut<select name="statut"><option value="brouillon">Brouillon</option><option value="publie">Publie</option></select></label>
    <?php elseif ($manage === 'sessions'): ?>
        <label>ID formation<input name="formation_id" required></label>
        <label>Titre formation<input name="titre" required></label>
        <label>Date debut<input type="date" name="date_debut" required></label>
        <label>Date fin<input type="date" name="date_fin" required></label>
        <label>Capacite max<input type="number" name="capacite_max" value="20" min="1"></label>
        <label>Statut<select name="statut"><option>planifiee</option><option>ouverte</option><option>fermee</option><option>terminee</option></select></label>
    <?php elseif (in_array($manage, ['articles', 'actualites'], true)): ?>
        <label>Titre<input name="titre" required></label>
        <label>Contenu<textarea name="contenu" rows="6" required></textarea></label>
        <?php if ($manage === 'articles'): ?><label>Statut<select name="statut"><option value="brouillon">Brouillon</option><option value="publie">Publie</option></select></label><?php endif; ?>
    <?php elseif ($manage === 'evenements'): ?>
        <label>Titre<input name="titre" required></label>
        <label>Description<textarea name="description" rows="4" required></textarea></label>
        <label>Date evenement<input type="date" name="date_evenement" required></label>
        <label>Lieu<input name="lieu" required></label>
        <label>Statut<select name="statut"><option value="actif">Actif</option><option value="archive">Archive</option></select></label>
    <?php elseif ($manage === 'users'): ?>
        <label>Nom<input name="nom" required></label>
        <label>Prenom<input name="prenom" required></label>
        <label>Email<input type="email" name="email" required></label>
        <label>Mot de passe<input type="password" name="mot_de_passe" required></label>
        <label>Role<select name="role"><option>etudiant</option><option>formateur</option><option>admin</option></select></label>
        <label>Statut<select name="statut"><option>actif</option><option>en_attente</option><option>suspendu</option><option>archive</option></select></label>
    <?php endif; ?>

    <button class="button" type="submit">Enregistrer</button>
</form>
