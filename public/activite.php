<?php

require_once __DIR__ . '/../src/bdd/bdd.php';

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    echo "Identifiant invalide";
    exit;
}

$sql = "SELECT * FROM activite WHERE id = :id";

$requete = $pdo->prepare($sql);
$requete->execute(["id" => $id]);

$activite = $requete->fetch(PDO::FETCH_ASSOC);

if (!$activite) {
    echo "Activité introuvable";
    exit;
}

$titrePage = "Activité";

require __DIR__ . '/../src/inclusions/entete.php';

?>

<div class="container">

    <h1><?= htmlspecialchars($activite["titre"]) ?></h1>

    <p><?= htmlspecialchars($activite["description"]) ?></p>

    <p>Date : <?= htmlspecialchars($activite["date_activite"]) ?></p>

    <p>Lieu : <?= htmlspecialchars($activite["lieu"]) ?></p>

    <p>Capacité : <?= $activite["capacite"] ?></p>

    <a href="activites.php">Retour</a>

</div>

<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>
