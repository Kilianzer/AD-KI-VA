<?php

session_start();

require_once __DIR__ . '/../src/bdd/bdd.php';

if (!isset($_SESSION["id_compte"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit;
}

$idCompte = $_SESSION["id_compte"];

$idActivite = filter_input(INPUT_POST, "id_activite", FILTER_VALIDATE_INT);

if (!$idActivite || $idActivite < 1) {
    echo "Identifiant invalide";
    exit;
}

$sql = "SELECT * FROM activite WHERE id = :id";

$requete = $pdo->prepare($sql);
$requete->execute(["id" => $idActivite]);

$activite = $requete->fetch(PDO::FETCH_ASSOC);

if (!$activite) {
    echo "Activité introuvable";
    exit;
}

if ($activite["etat"] !== "ouverte") {
    echo "Activité annulée";
    exit;
}

if (strtotime($activite["date_activite"]) <= time()) {
    echo "Activité passée";
    exit;
}

$sql = "SELECT * FROM inscription
        WHERE id_compte = :compte
        AND id_activite = :activite";

$requete = $pdo->prepare($sql);

$requete->execute([
    "compte" => $idCompte,
    "activite" => $idActivite
]);

if ($requete->fetch()) {
    echo "Vous êtes déjà inscrit";
    exit;
}

$sql = "SELECT COUNT(*) FROM inscription
        WHERE id_activite = :id";

$requete = $pdo->prepare($sql);
$requete->execute(["id" => $idActivite]);

$nombreInscrits = $requete->fetchColumn();

if ($nombreInscrits >= $activite["capacite"]) {
    echo "Activité complète";
    exit;
}

$sql = "INSERT INTO inscription (id_compte, id_activite)
        VALUES (:compte, :activite)";

$requete = $pdo->prepare($sql);

$requete->execute([
    "compte" => $idCompte,
    "activite" => $idActivite
]);

header("Location: activite.php?id=" . $idActivite, true, 303);
exit;