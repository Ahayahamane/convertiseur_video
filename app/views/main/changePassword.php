<section id="changePassword" class="form-container">
    <form class="fondSecondaire" method="POST" action="?path=changePassword">

        <input type="hidden" name="token" value="<?= $datas['token'] ?>">

        <div class="fields-box">
            <div class="field">
                <label>Nouveau mot de passe</label>

                <input type="password" name="password" placeholder="Nouveau mot de passe">

                <?php if (!empty($datas['password'])): ?>
                    <span class="error"><?= $datas['password'] ?></span>
                <?php endif ?>
            </div>
        </div>

        <button class="button fondAction" type="submit">Modifier le mot de passe</button>

    </form>
</section>