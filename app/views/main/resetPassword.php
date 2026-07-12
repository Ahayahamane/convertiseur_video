<section id="resetPassword" class="form-container">
    <form class="fondSecondaire" method="POST" action="?path=resetPassword">

        <div class="fields-box">
            <div class="field">
                <label>Votre adresse email</label>

                <input type="email" name="email" placeholder="Adresse email" <?php if (!empty($datas['email'])): ?> value="<?= htmlspecialchars($datas['email']) ?>" <?php endif ?>>

                <?php if (!empty($datas['errors']['email'])): ?>
                    <span class="error"><?= $datas['errors']['email'] ?></span>
                <?php endif ?>
            </div>
        </div>

        <button class="button fondAction" type="submit" name="reset">Réinitialiser mon mot de passe</button>

        <p><a href="?path=firstLogin">Retour à la connexion</a></p>

    </form>
</section>