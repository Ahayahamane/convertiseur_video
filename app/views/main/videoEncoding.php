<section id="videoEncoding">
    <form class="fond" method="POST" action="?path=videoEncoding" enctype="multipart/form-data">

        <div class="fields-box">

            <div class="field fondVertClair">
                <label>Titre de la vidéo</label>
                <input type="text" name="title" placeholder="Titre de la vidéo"
                    <?php if (!empty($_POST["title"])): ?>
                    value="<?= htmlspecialchars($_POST["title"]) ?>"
                    <?php endif; ?>>

                <?php
                if (!empty($datas['title'])) {
                    echo "<br><span class='error'>{$datas['title']}</span>";
                }
                ?>
            </div>

            <div class="field fond">
                <label>Résumé</label>
                <textarea name="summary" placeholder="Résumé de la vidéo"><?php
                                                                            if (!empty($_POST["summary"])) {
                                                                                echo htmlspecialchars($_POST["summary"]);
                                                                            }
                                                                            ?></textarea>

                <?php
                if (!empty($datas['summary'])) {
                    echo "<br><span class='error'>{$datas['summary']}</span>";
                }
                ?>
            </div>

            <div class="field fond">
                <label>Vidéo à convertir</label>
                <input type="file" name="video" accept=".mp4,.webm">

                <?php
                if (!empty($datas['file'])) {
                    echo "<br><span class='error'>{$datas['file']}</span>";
                }
                ?>
            </div>

            <div class="field fond">
                <label>Format de destination</label>
                <select name="format">

                    <option value="">-- Choisir un format --</option>

                    <option value="mp4"
                        <?= (!empty($_POST['format']) && $_POST['format'] === 'mp4') ? 'selected' : ''; ?>>
                        MP4
                    </option>

                    <option value="mkv"
                        <?= (!empty($_POST['format']) && $_POST['format'] === 'mkv') ? 'selected' : ''; ?>>
                        MKV
                    </option>

                    <option value="webm"
                        <?= (!empty($_POST['format']) && $_POST['format'] === 'webm') ? 'selected' : ''; ?>>
                        WebM
                    </option>

                </select>

                <?php
                if (!empty($datas['format'])) {
                    echo "<br><span class='error'>{$datas['format']}</span>";
                }
                ?>
            </div>

            <div class="field fond">
                <label>Codec vidéo</label>
                <select name="codec">

                    <option value="">-- Choisir un codec --</option>

                    <option value="h264"
                        <?= (!empty($_POST['codec']) && $_POST['codec'] === 'h264') ? 'selected' : ''; ?>>
                        H264
                    </option>

                    <option value="h265"
                        <?= (!empty($_POST['codec']) && $_POST['codec'] === 'h265') ? 'selected' : ''; ?>>
                        H265
                    </option>

                    <option value="av1"
                        <?= (!empty($_POST['codec']) && $_POST['codec'] === 'av1') ? 'selected' : ''; ?>>
                        AV1
                    </option>

                </select>

                <?php
                if (!empty($datas['codec'])) {
                    echo ("<br><span class='error'>" . $datas['codec'] . "</span>");
                }
                ?>
            </div>

        </div>

        <input class="button fond" type="submit" name="encode" value="Convertir la vidéo">

    </form>
</section>