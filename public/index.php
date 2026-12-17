<?php
	declare(strict_types=1);

	require_once dirname(__DIR__).'/src/bootstrap.php';

	$dbStatus										= ['ok' => false, 'error' => ''];

	try
	{
		$pdo										= getDb();
		$row										= $pdo->query('SELECT current_database() AS db, current_user AS usr, version() AS ver')->fetch();
		$dbStatus									= [
														'ok'               => true,
														'database'         => $row['db'],
														'user'             => $row['usr'],
														'version'          => $row['ver'],
													];
	} catch (Throwable $e)
	{
		$dbStatus['error']							= $e->getMessage();
	}

	render('home', ['dbStatus' => $dbStatus], 'Rémilefabo — Accueil');
