<section id="new_account" class="form-container">
    <form class="fondSecondaire" method="POST" action="?path=register">

        <div class="fields-box">
            <div class="field">
                <label>Votre identifiant</label>
                <input type="text" name="login" placeholder="Votre identifiant" <?php if (!empty($_POST["login"])): ?> value="<?= htmlspecialchars($_POST["login"]) ?>" <?php endif ?>>
                <?php if (!empty($datas['login'])): ?>
                    <span class="error"><?= $datas['login'] ?></span>
                <?php endif ?>
            </div>

            <div class="field">
                <label>Votre mot de passe</label>
                <input type="password" name="password" placeholder="Votre mot de passe">
                <?php if (!empty($datas['password'])): ?>
                    <span class="error"><?= $datas['password'] ?></span>
                <?php endif ?>
            </div>

            <div class="field">
                <label>Votre adresse mail</label>
                <input type="email" name="email" placeholder="Votre e-mail" <?php if (!empty($_POST["email"])): ?> value="<?= htmlspecialchars($_POST["email"]) ?>" <?php endif ?>>
                <?php if (!empty($datas['email'])): ?>
                    <span class="error"><?= $datas['email'] ?></span>
                <?php endif ?>
            </div>
        </div>

        <button class="button fondAction" type="submit" name="register">S'enregistrer</button>

    </form>
</section>