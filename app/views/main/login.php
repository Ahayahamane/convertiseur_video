<section id="login">
    <form class="fond" method="POST" action="?path=login">
        <?php
        if (isset($datas['wrong'])) {
            echo ("<br><span class='error'>" . $datas['wrong'] . "</span>");
        } ?>
        <div class="fields-box">
            <div class="field fondVertClair">
                <label>Votre identifiant</label>
                <input type="text" name="login" placeholder="Identifiant" <?php if (!empty($_POST["login"])): ?>
                    value=<?=htmlspecialchars($_POST["login"]) ?>
                    <?php endif ?>>
                <?php if (!empty($datas['login'])) {
                        echo ("<br><span class='error'>" . $datas['login'] . "</span>");
                } ?>
            </div>

            <div class="field fondVertClair">
                <label>Votre mot de passe</label>
                <input type="password" name="password" placeholder="mot de passe">
                <?php if (!empty($datas['password'])) {
                        echo ("<br><span class='error'>" . $datas['password'] . "</span>");
                } ?>
            </div>
        </div><br>

        <input class="button fondVertClair" type="submit" name="connect" value="Connection">
        <p>Pas de compte? : Créez en un <a href="?path=firstRegister">ici</a></p>
        <p>Mot de passe oublié ? <a href="?path=resetPassword">Réinitialisez-le ici</a></p>
    </form>
</section>