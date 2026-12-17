<?php
	declare(strict_types=1);

	function e(?string $value): string
	{
		return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
	}

	function render(string $viewName, array $data = [], string $title = 'Rémilefabo'): void
	{
		extract($data, EXTR_SKIP);
		$pageTitle									= $title;

		require dirname(__DIR__).'/views/partials/header.php';
		require dirname(__DIR__).'/views/'.$viewName.'.php';
		require dirname(__DIR__).'/views/partials/footer.php';
	}
