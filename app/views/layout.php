<?php
/**
 * Variable fournie par AbstractController::display_view()
 * Contient le chemin de la vue à afficher dans la section main du layout.
 *
 * @var string $view_path
 */
?>

<!DOCTYPE html>
<html lang="fr">
<head>
	<?php //require VIEW . '/head.php' ?>
	 <meta charset="UTF-8">
    <title>Convertiseur Vidéo</title>
</head>
<body>
	<?php //require VIEW . '/interactiveMessage.php' ?>
	<?php //require VIEW . '/header.php' ?>
	<main>
		<?php require $view_path ?>
	</main>
	<footer>
		<?php //require VIEW . '/footer.php' ?>
	</footer>
</body>
</html>