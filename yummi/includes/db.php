<?php
// Connexion PDO + session. Adapter les 4 constantes à l'hébergement o2switch.
const DB_HOST = 'localhost';
const DB_NAME = 'mirval_atable';
const DB_USER = 'root';
const DB_PASS = '';

session_start();
try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Connexion à la base impossible.');
}
require __DIR__ . '/fonctions.php';
require __DIR__ . '/requetes.php';
