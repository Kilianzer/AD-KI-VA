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

$sql = "SELECT * FROM activite
        WHERE id = :id
        AND etat = 'ouverte'
        AND date_activite > NOW()";

$requete = $pdo->prepare($sql);
$requete->execute(["id" => $idActivite]);

if (!$requete->fetch()) {
    echo "Désistement impossible";
    exit;
}

$sql = "DELETE FROM inscription
        WHERE id_compte = :compte
        AND id_activite = :activite";

$requete = $pdo->prepare($sql);

$requete->execute([
    "compte" => $idCompte,
    "activite" => $idActivite
]);

header("Location: mes_inscriptions.php", true, 303);
exit;