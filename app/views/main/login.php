<section id="login" class="form-container">
    <form class="fondSecondaire" method="POST" action="?path=login">
        <?php if (!empty($datas['wrong'])): ?>
            <span class="error"><?= $datas['wrong'] ?></span>
        <?php endif ?>

        <div class="fields-box">
            <div class="field">
                <label>Votre identifiant</label>
                <input type="text" name="login" placeholder="Identifiant" <?php if (!empty($_POST["login"])): ?> value="<?= htmlspecialchars($_POST["login"]) ?>" <?php endif ?>>
                <?php if (!empty($datas['login'])): ?>
                    <span class="error"><?= $datas['login'] ?></span>
                <?php endif ?>
            </div>

            <div class="field">
                <label>Votre mot de passe</label>
                <input type="password" name="password" placeholder="Mot de passe">
                <?php if (!empty($datas['password'])): ?>
                    <span class="error"><?= $datas['password'] ?></span>
                <?php endif ?>
            </div>
        </div>

        <button class="button fondAction" type="submit" name="connect">Connexion</button>

        <p>Pas de compte ? <a href="?path=firstRegister">Créez-en un ici</a></p>
        <p>Mot de passe oublié ? <a href="?path=resetPassword">Réinitialisez-le ici</a></p>
    </form>
</section>