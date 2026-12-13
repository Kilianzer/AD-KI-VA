<?php

session_start();

require_once __DIR__ . '/../src/bdd/bdd.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!isset($_POST["email"], $_POST["mot_de_passe"])) {
        echo "Champs manquants";
        exit;
    }

    if (!is_string($_POST["email"])) {
        echo "Email invalide";
        exit;
    }

    if (!is_string($_POST["mot_de_passe"])) {
        echo "Mot de passe invalide";
        exit;
    }

    $email = trim($_POST["email"]);
    $motDePasse = $_POST["mot_de_passe"];

    if ($email === "" || $motDePasse === "") {
        echo "Tous les champs sont obligatoires";
        exit;
    }

    $sql = "SELECT * FROM compte WHERE email = :email";

    $requete = $pdo->prepare($sql);
    $requete->execute(["email" => $email]);

    $compte = $requete->fetch(PDO::FETCH_ASSOC);

    if ($compte && password_verify($motDePasse, $compte["mot_de_passe"])) {

        session_regenerate_id(true);

        $_SESSION["id_compte"] = $compte["id_compte"];
        $_SESSION["prenom"] = $compte["prenom"];

        header("Location: activites.php", true, 303);
        exit;

    } else {
        echo "Email ou mot de passe incorrect";
    }
}