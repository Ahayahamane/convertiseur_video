<section id="new_account">
    <form class="fond" method="POST" action="?path=register">
        <div class="fields-box">
            <div class="field fondVertClair">
                <label>Votre identifiant </label>
                <input type="text" name="login" placeholder="Votre identifiant"
                    <?php if (!empty($_POST["login"])): ?>
                    value=<?= $_POST["login"] ?>
                    <?php endif ?>>
                <?php
                if (!empty($datas['login'])) {
                        echo ("<br><span class='error'>" . $datas['login'] . "</span>");
                } ?>
            </div>
            <div class="field fond">
                <label>Votre mot de passe</label>
                <input type="password" name="password" placeholder="Votre mot de passe"
                    <?php if (!empty($_POST["password"])): ?>
                    value=<?= $_POST["password"] ?>
                    <?php endif ?>>
                <?php
                if (!empty($datas['password'])) {
                        echo ("<br><span class='error'>" . $datas['password'] . "</span>");
                } ?>
            </div>
            <div id="mail" class="field fond">
                <label>Votre adresse mail</label>
                <input type="text" name="email" placeholder="Votre e-mail"
                    <?php if (!empty($_POST["email"])): ?>
                    value=<?= $_POST["email"] ?>
                    <?php endif ?>>
                <?php
                if (!empty($datas['email'])) {
                        echo ("<br><span class='error'>" . $datas['email'] . "</span>");
                } ?>
            </div>
        </div>
        <input class="button fond" type="submit" name="register" value="S'enregistrer">
    </form>
</section>