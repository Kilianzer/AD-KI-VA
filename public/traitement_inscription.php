<?php

require_once __DIR__ . '/../src/bdd/bdd.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!isset($_POST["nom"], $_POST["prenom"], $_POST["email"], $_POST["mot_de_passe"])) {
        echo "Champs manquants";
        exit;
    }

    $nom = trim($_POST["nom"]);
    $prenom = trim($_POST["prenom"]);
    $email = trim($_POST["email"]);
    $motDePasse = $_POST["mot_de_passe"];

    if ($nom === "" || $prenom === "" || $email === "" || $motDePasse === "") {
        echo "Tous les champs sont obligatoires";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Email invalide";
        exit;
    }

    $sql = "SELECT id_compte FROM compte WHERE email = :email";

    $requete = $pdo->prepare($sql);
    $requete->execute(["email" => $email]);

    if ($requete->fetch()) {
        echo "Email déjà utilisé";
        exit;
    }

    $motDePasse = password_hash($motDePasse, PASSWORD_DEFAULT);

    $sql = "INSERT INTO compte (nom, prenom, email, mot_de_passe)
            VALUES (:nom, :prenom, :email, :mot_de_passe)";

    $requete = $pdo->prepare($sql);

    $requete->execute([
        "nom" => $nom,
        "prenom" => $prenom,
        "email" => $email,
        "mot_de_passe" => $motDePasse
    ]);

    echo "Inscription réussie";
}