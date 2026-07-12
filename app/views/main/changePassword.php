<section id="changePassword">
    <form class="fond" method="POST" action="?path=changePassword">

        <input type="hidden" name="token" value="<?= $datas['token'] ?>">

        <div class="fields-box">

            <div class="field fondVertClair">
                <label>Nouveau mot de passe</label>

                <input type="password" name="password" placeholder="Nouveau mot de passe">
                <?php if (!empty($datas['password'])) {
                    echo ("<br><span class='error'>" . $datas['password'] . "</span>");
                }?>
            </div>

        </div>

        <input class="button fondVertClair" type="submit" value="Modifier le mot de passe">

    </form>
</section>