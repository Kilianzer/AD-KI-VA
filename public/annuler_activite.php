<?php

session_start();

if (!isset($_SESSION["id_compte"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../src/bdd/bdd.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    echo "Identifiant invalide";
    exit;
}

$sql = "UPDATE activite
        SET etat = 'annulee'
        WHERE id = :id
        AND id_organisateur = :organisateur
        AND etat = 'ouverte'
        AND date_activite > NOW()";

$requete = $pdo->prepare($sql);

$requete->execute([
    "id" => $id,
    "organisateur" => $_SESSION["id_compte"]
]);

if ($requete->rowCount() === 0) {
    echo "Annulation impossible";
    exit;
}

header("Location: mes_activites.php", true, 303);
exit;