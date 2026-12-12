<?php

require_once __DIR__ . '/../../config/connexion.local.php';

$dsn = "mysql:host=" . $serveur
    . ";port=" . $port
    . ";dbname=" . $nomBDD
    . ";charset=utf8mb4";

$pdo = new PDO($dsn, $utilisateur, $motDePasse);

$pdo->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION
);