<?php if (!empty($datas['videos'])): ?>

    <?php foreach ($datas['videos'] as $video): ?>

        <div class="video-card fondSecondaire">

            <h2>
                <?= htmlspecialchars($video->get('title')) ?>
            </h2>

            <p>
                <?= htmlspecialchars($video->get('summary')) ?>
            </p>

            <p class="video-info">
                <strong>Format :</strong>
                <?= strtoupper(htmlspecialchars($video->get('format'))) ?>

                <strong>Codec :</strong>
                <?= strtoupper(htmlspecialchars($video->get('codec'))) ?>
            </p>

            <video controls>
                <source
                    src="<?= htmlspecialchars($video->get('file')) ?>"
                    type="<?= ($video->get('format') === 'mkv') ? 'video/x-matroska' : 'video/' . htmlspecialchars($video->get('format')) ?>">
            </video>

            <div class="actions">

                <a class="button fondAction" href="?path=firstUpdateMedia&id=<?= htmlspecialchars($video->get('id')) ?>">
                    Modifier
                </a>

                <a class="button fondAction" href="?path=deleteMedia&id=<?= htmlspecialchars($video->get('id')) ?>">
                    Supprimer
                </a>

            </div>

        </div>

    <?php endforeach; ?>

    <div class="pagination">

        <?php if ($datas['page'] > 1): ?>

            <a href="?path=videoList&page=<?= $datas['page'] - 1 ?>">
                ← Vidéos précédentes
            </a>

        <?php endif; ?>

        <a href="?path=videoList&page=<?= $datas['page'] + 1 ?>">
            Vidéos suivantes →
        </a>

    </div>

<?php else: ?>

    <p class="empty-video-message">Aucune vidéo disponible.</p>

<?php endif; ?>