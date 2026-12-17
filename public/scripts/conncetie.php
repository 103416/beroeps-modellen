<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
try {
    $dbPath = __DIR__ . '/../../database/identifier.sqlite';
    $pdo = new PDO("sqlite:" . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $error) {
    echo 'Error: ' . $error->getMessage();
}
