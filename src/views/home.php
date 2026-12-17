<div class="home">
	<h1>Bienvenue sur Rémilefabo</h1>
	<p>Plateforme de gestion de troc de fèves pour les adhérents de l'association.</p>
	<img src="assets/img/remilefabo.png" alt="Logo Rémilefabo" class="logo">
</div>

<article>
	<header><strong>État de la connexion PostgreSQL</strong></header>
	<?php if ($dbStatus['ok']): ?>
		<p class="status-ok">
			Connexion réussie à la base <code><?= e($dbStatus['database']) ?></code>
			en tant que <code><?= e($dbStatus['user']) ?></code>.
		</p>
		<small><?= e($dbStatus['version']) ?></small>
	<?php else: ?>
		<p class="status-err">
			Connexion impossible : <?= e($dbStatus['error']) ?>
		</p>
	<?php endif; ?>
</article>
