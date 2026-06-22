<section class="section auth-layout">
    <div>
        <p class="eyebrow">Connexion</p>
        <h1>Acceder a votre espace CFPEMP.</h1>
        <p>Les comptes etudiants doivent etre valides par un administrateur avant l'acces complet.</p>
    </div>
    <form class="form" method="post" action="actions/auth/connexion.php">
        <label>Email<input type="email" name="email" required></label>
        <label>Mot de passe<input type="password" name="mot_de_passe" required></label>
        <button class="button" type="submit">Se connecter</button>
        <p>Pas encore de compte? <a href="<?= e(url('inscription')) ?>">Creer un compte</a></p>
    </form>
</section>
