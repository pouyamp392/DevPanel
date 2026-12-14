<?php

$config = parse_ini_file(__DIR__ . '/db.env', false, INI_SCANNER_RAW);

if ($config === false) {
    throw new RuntimeException('Database configuration file not found.');
}

$db = new PDO(
    "mysql:host={$config['DB_HOST']};dbname={$config['DB_NAME']};charset=utf8mb4",
    $config['DB_USER'],
    $config['DB_PASS'],
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);