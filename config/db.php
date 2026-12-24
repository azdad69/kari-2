<?php

function db() {
    $host = "localhost";
    $dbname = "kari";
    $user = "root";
    $password = "NewPassword123!";

    try {
        $pdo = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $user,
            $password
        );

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $pdo;

    } catch (PDOException $e) {
        die("Erreur de connexion a la base de donnees.");
    }
}