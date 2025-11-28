<?php

if (!defined('APP')) {
    http_response_code(403);
    exit;
}

function getPDOConnection()
{
    $dbHost     = 'localhost';
    $dbName     = 'test';
    $dbUser     = 'root';
    $dbPass     = '';
    $dbCharset  = 'utf8mb4';

    $dsn = "mysql:host=$dbHost;dbname=$dbName;charset=$dbCharset";

    $pdoOptions = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    return new PDO($dsn, $dbUser, $dbPass, $pdoOptions);
}