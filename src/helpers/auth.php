<?php
	declare(strict_types=1);

	function currentUser(): ?array
	{
		return $_SESSION['user'] ?? null;
	}

	function isLoggedIn(): bool
	{
		return currentUser() !== null;
	}

	function isBureau(): bool
	{
		$user										= currentUser();
		if ($user === null)
		{
			return false;
		}
		return in_array($user['fonction'] ?? '', ['PRESIDENT', 'VICE_PRESIDENT', 'SECRETAIRE'], true);
	}

	function isPresidence(): bool
	{
		$user										= currentUser();
		if ($user === null)
		{
			return false;
		}
		return in_array($user['fonction'] ?? '', ['PRESIDENT', 'VICE_PRESIDENT'], true);
	}

	function isSecretaire(): bool
	{
		$user										= currentUser();
		return ($user['fonction'] ?? '') === 'SECRETAIRE';
	}

	function requireLogin(): void
	{
		if (!isLoggedIn())
		{
			header('Location: /login.php');
			exit;
		}
	}

	function requireRole(array $allowedRoles): void
	{
		requireLogin();
		$role										= currentUser()['fonction'] ?? '';
		if (!in_array($role, $allowedRoles, true))
		{
			http_response_code(403);
			echo 'Accès refusé.';
			exit;
		}
	}
