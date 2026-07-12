<section id="video_edit">

    <form class="fond" method="POST" action="?path=updateMedia">

        <div class="fields-box">

            <input 
                type="hidden" 
                name="id" 
                value="<?= htmlspecialchars($datas['formData']['id'] ?? $datas['video']->get('id')) ?>"
            >


            <div class="field fondVertClair">

                <label>
                    Titre de la vidéo
                </label>

                <input 
                    type="text" 
                    name="title" 
                    placeholder="Titre de la vidéo"

                    <?php if (isset($datas['formData']['title'])): ?>
                        value="<?= htmlspecialchars($datas['formData']['title']) ?>"
                    <?php else: ?>
                        value="<?= htmlspecialchars($datas['video']->get('title')) ?>"
                    <?php endif ?>
                >

                <?php if (!empty($datas['errors']['title'])): ?>

                    <br>
                    <span class="error">
                        <?= htmlspecialchars($datas['errors']['title']) ?>
                    </span>

                <?php endif ?>

            </div>


            <div class="field fond">

                <label>
                    Résumé de la vidéo
                </label>

                <textarea 
                    name="summary" 
                    placeholder="Résumé de la vidéo"
                ><?php
                    if (isset($datas['formData']['summary'])) {
                        echo htmlspecialchars($datas['formData']['summary']);
                    } else {
                        echo htmlspecialchars($datas['video']->get('summary'));
                    }
                ?></textarea>


                <?php if (!empty($datas['errors']['summary'])): ?>

                    <br>
                    <span class="error">
                        <?= htmlspecialchars($datas['errors']['summary']) ?>
                    </span>

                <?php endif ?>

            </div>


            <div class="field fond">

                <label>
                    Format vidéo
                </label>

                <input 
                    type="text" 
                    value="<?= htmlspecialchars($datas['video']->get('format')) ?>"
                    disabled
                >

            </div>


        </div>


        <input 
            class="button fond" 
            type="submit" 
            value="Modifier la vidéo"
        >


    </form>

</section>