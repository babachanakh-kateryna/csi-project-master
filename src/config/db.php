<?php
	declare(strict_types=1);

	function env(string $key, string $default = ''): string
	{
		$value										= getenv($key);
		if ($value !== false && $value !== '')
		{
			return $value;
		}
		return $_ENV[$key] ?? $default;
	}

	function getDb(): PDO
	{
		static $pdo = null;

		if ($pdo === null)
		{
			$host									= env('DB_HOST', 'localhost');
			$port									= env('DB_PORT', '5432');
			$name									= env('DB_NAME', 'remilefabo');
			$user									= env('DB_USER', 'app_remilefabo');
			$pass									= env('DB_PASSWORD', '');

			$dsn									= 'pgsql:host='.$host.';port='.$port.';dbname='.$name;

			$pdo									= new PDO($dsn, $user, $pass, [
														PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
														PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
														PDO::ATTR_EMULATE_PREPARES => false,
													]);
		}

		return $pdo;
	}
