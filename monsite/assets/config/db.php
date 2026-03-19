<?php

// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'kande_smart_group');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

function getPDO(): PDO
{
    static $pdo = null;

    if ($pdo !== null) {
        return $pdo;
    }

    if (!extension_loaded('pdo_mysql')) {
        throw new RuntimeException('L\'extension PHP "pdo_mysql" n\'est pas activée. Activez-la dans votre configuration PHP (php.ini) puis redémarrez le serveur.');
    }

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        throw new RuntimeException('Connexion à la base de données impossible : ' . $e->getMessage(), 0, $e);
    }

    return $pdo;
}

session_start();

