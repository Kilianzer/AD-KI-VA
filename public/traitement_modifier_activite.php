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

if (!isset($_POST["titre"], $_POST["description"],
    $_POST["date_activite"], $_POST["lieu"])) {
    echo "Champs manquants";
    exit;
}

if (!is_string($_POST["titre"]) || !is_string($_POST["description"])
    || !is_string($_POST["lieu"]) || !is_string($_POST["date_activite"])) {
    echo "Champs invalides";
    exit;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$titre = trim($_POST["titre"]);
$description = trim($_POST["description"]);
$date = $_POST["date_activite"];
$lieu = trim($_POST["lieu"]);
$capacite = filter_input(INPUT_POST, "capacite", FILTER_VALIDATE_INT);
$categorie = filter_input(INPUT_POST, "id_categorie", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    echo "Identifiant invalide";
    exit;
}

if ($titre === "" || $description === "" || $lieu === "" || $date === "") {
    echo "Tous les champs sont obligatoires";
    exit;
}

if (!$capacite || $capacite < 1) {
    echo "Capacité invalide";
    exit;
}

if (strtotime($date) <= time()) {
    echo "La date doit être dans le futur";
    exit;
}

$sql = "SELECT * FROM activite
        WHERE id = :id
        AND id_organisateur = :organisateur
        AND etat = 'ouverte'
        AND date_activite > NOW()";

$requete = $pdo->prepare($sql);

$requete->execute([
    "id" => $id,
    "organisateur" => $_SESSION["id_compte"]
]);

if (!$requete->fetch()) {
    echo "Modification impossible";
    exit;
}

$sql = "SELECT id_categorie FROM categorie WHERE id_categorie = :id";

$requete = $pdo->prepare($sql);
$requete->execute(["id" => $categorie]);

if (!$requete->fetch()) {
    echo "Catégorie invalide";
    exit;
}

$sql = "SELECT COUNT(*) FROM inscription WHERE id_activite = :id";

$requete = $pdo->prepare($sql);
$requete->execute(["id" => $id]);

$nombreInscrits = $requete->fetchColumn();

if ($capacite < $nombreInscrits) {
    echo "La capacité est inférieure au nombre d'inscrits";
    exit;
}

$date = date("Y-m-d H:i:s", strtotime($date));

$sql = "UPDATE activite SET
        titre = :titre,
        description = :description,
        date_activite = :date,
        lieu = :lieu,
        capacite = :capacite,
        id_categorie = :categorie
        WHERE id = :id
        AND id_organisateur = :organisateur
        AND etat = 'ouverte'
        AND date_activite > NOW()";

$requete = $pdo->prepare($sql);

$requete->execute([
    "titre" => $titre,
    "description" => $description,
    "date" => $date,
    "lieu" => $lieu,
    "capacite" => $capacite,
    "categorie" => $categorie,
    "id" => $id,
    "organisateur" => $_SESSION["id_compte"]
]);

header("Location: mes_activites.php", true, 303);
exit;