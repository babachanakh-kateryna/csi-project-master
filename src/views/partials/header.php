<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= e($pageTitle ?? 'Rémilefabo') ?></title>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
	<link rel="stylesheet" href="assets/css/style.css">
	<link rel="icon" href="assets/img/remilefabo.png" type="image/png">
</head>
<body>
	<header class="container">
		<nav>
			<ul>
				<li><strong><a href="index.php">Rémilefabo</a></strong></li>
			</ul>
			<ul>
				<?php if (isLoggedIn()): ?>
					<li><a href="collection.php">Ma collection</a></li>
					<li><a href="recherche.php">Rechercher</a></li>
					<li><a href="trocs.php">Mes trocs</a></li>
					<?php if (isPresidence()): ?>
						<li><a href="supervision.php">Supervision</a></li>
					<?php endif; ?>
					<?php if (isSecretaire()): ?>
						<li><a href="membres.php">Membres</a></li>
					<?php endif; ?>
					<li><a href="logout.php">Déconnexion</a></li>
				<?php else: ?>
					<li><a href="login.php">Connexion</a></li>
				<?php endif; ?>
			</ul>
		</nav>
	</header>
	<main class="container">
