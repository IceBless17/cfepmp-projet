<section class="section auth-layout">
    <div>
        <p class="eyebrow">Espace etudiant</p>
        <h1>Creer un compte etudiant.</h1>
        <p>Apres inscription, votre compte passe en statut <strong>en_attente</strong> jusqu'a validation par l'administration.</p>
    </div>
    <form class="form" method="post" action="actions/auth/inscription.php">
        <label>Nom<input name="nom" required></label>
        <label>Prenom<input name="prenom" required></label>
        <label>Email<input type="email" name="email" required></label>
        <label>Telephone<input name="telephone"></label>
        <label>Mot de passe<input type="password" name="mot_de_passe" minlength="6" required></label>
        <button class="button" type="submit">Envoyer la demande</button>
    </form>
</section>
