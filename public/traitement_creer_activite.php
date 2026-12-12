<?php

session_start();

<<<<<<< HEAD
require_once DIR . '/../src/bdd/bdd.php';
=======
require_once __DIR__ . '/../src/bdd/bdd.php';
>>>>>>> 0f51c2256c484a662f166fdeba13d0022316d765

if (!isset($_SESSION["id_compte"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit;
}

if (!isset($_POST["titre"], $_POST["description"], $_POST["date_activite"],
    $_POST["lieu"], $_POST["capacite"], $_POST["id_categorie"])) {
    echo "Champs manquants";
    exit;
}

<<<<<<< HEAD
if (!is_string($_POST["titre"])  !is_string($_POST["description"])
     !is_string($_POST["lieu"])  !is_string($_POST["date_activite"])) {
=======
if (!is_string($_POST["titre"]) || !is_string($_POST["description"])
    || !is_string($_POST["lieu"]) || !is_string($_POST["date_activite"])) {
>>>>>>> 0f51c2256c484a662f166fdeba13d0022316d765
    echo "Champs invalides";
    exit;
}

$titre = trim($_POST["titre"]);
$description = trim($_POST["description"]);
$date = $_POST["date_activite"];
$lieu = trim($_POST["lieu"]);
$capacite = filter_input(INPUT_POST, "capacite", FILTER_VALIDATE_INT);
$categorie = filter_input(INPUT_POST, "id_categorie", FILTER_VALIDATE_INT);

<<<<<<< HEAD
if ($titre === ""  $description === ""  $lieu === ""  $date === "") {
=======
if ($titre === "" || $description === "" || $lieu === "" || $date === "") {
>>>>>>> 0f51c2256c484a662f166fdeba13d0022316d765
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

$sql = "SELECT * FROM categorie WHERE id_categorie = :id";

$requete = $pdo->prepare($sql);
$requete->execute(["id" => $categorie]);

if (!$requete->fetch()) {
    echo "Catégorie invalide";
    exit;
}

$date = date("Y-m-d H:i:s", strtotime($date));

$sql = "INSERT INTO activite
        (titre, description, date_activite, lieu, capacite, id_categorie, id_organisateur)
        VALUES (:titre, :description, :date, :lieu, :capacite, :categorie, :organisateur)";

$requete = $pdo->prepare($sql);

$requete->execute([
    "titre" => $titre,
    "description" => $description,
    "date" => $date,
    "lieu" => $lieu,
    "capacite" => $capacite,
    "categorie" => $categorie,
    "organisateur" => $_SESSION["id_compte"]
]);

header("Location: activites.php", true, 303);
exit;