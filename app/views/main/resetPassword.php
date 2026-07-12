<section id="resetPassword">
    <form class="fond" method="POST" action="?path=resetPassword">

        <div class="fields-box">

            <div class="field fondVertClair">
                <label>Votre adresse email</label>

                <input type="text" name="email" placeholder="Adresse email"
                    <?php if (!empty($datas['email'])): ?>
                        value="<?= htmlspecialchars($datas['email']) ?>"
                    <?php endif ?>>

                <?php if (!empty($datas['errors']['email'])) {
                    echo ("<br><span class='error'>" . $datas['errors']['email'] . "</span>");
                } ?>

            </div>

        </div>

        <input class="button fondVertClair" type="submit" name="reset" value="Réinitialiser mon mot de passe">

        <p>
            <a href="?path=firstLogin">Retour à la connexion</a>
        </p>

    </form>
</section>