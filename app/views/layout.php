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
		<?php require VIEW . '/head.php' ?>
	</head>

	<body class="page fondPrincipal">
		<header class="fondSecondaire">
			<?php require VIEW . '/interactiveMessage.php' ?>
			<?php require VIEW . '/header.php' ?>
			<?php require VIEW . '/navbar.php' ?>
		</header>

		<main>
			<?php require $view_path ?>
		</main>

		<footer class="fondSecondaire">
			<?php require VIEW . '/navbar.php' ?>
			<?php require VIEW . '/footer.php' ?>
		</footer>
	</body>

</html>