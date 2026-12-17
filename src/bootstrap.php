<?php
	declare(strict_types=1);

	if (session_status() === PHP_SESSION_NONE)
	{
		session_start();
	}

	// Chargement simple du fichier .env à la racine du projet
	$envPath										= dirname(__DIR__).'/.env';
	if (is_readable($envPath))
	{
		$lines										= file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
		foreach ($lines as $line)
		{
			$trimmed								= trim($line);
			if ($trimmed === '' || str_starts_with($trimmed, '#'))
			{
				continue;
			}
			$parts									= explode('=', $trimmed, 2);
			if (count($parts) === 2)
			{
				$key								= trim($parts[0]);
				$value								= trim($parts[1], " \t\n\r\0\x0B\"'");
				$_ENV[$key] = $value;
				putenv($key.'='.$value);
			}
		}
	}

	require_once __DIR__.'/config/db.php';
	require_once __DIR__.'/helpers/auth.php';
	require_once __DIR__.'/helpers/view.php';
