<?php

session_start();

if (!isset($_SESSION["id_compte"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../src/bdd/bdd.php';

$titrePage = "Liste des inscrits";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    echo "Identifiant invalide";
    exit;
}

$sql = "SELECT * FROM activite
        WHERE id = :id
        AND id_organisateur = :organisateur";

$requete = $pdo->prepare($sql);

$requete->execute([
    "id" => $id,
    "organisateur" => $_SESSION["id_compte"]
]);

$activite = $requete->fetch(PDO::FETCH_ASSOC);

if (!$activite) {
    echo "Accès refusé";
    exit;
}

$sql = "SELECT nom, prenom, email FROM compte
        WHERE id_compte IN (
            SELECT id_compte FROM inscription
            WHERE id_activite = :id
        )";

$requete = $pdo->prepare($sql);
$requete->execute(["id" => $id]);

$inscrits = $requete->fetchAll(PDO::FETCH_ASSOC);

require __DIR__ . '/../src/inclusions/entete.php';
?>

<h1>Liste des inscrits</h1>

<h2><?= htmlspecialchars($activite["titre"]) ?></h2>

<p>Nombre d'inscrits : <?= count($inscrits) ?></p>

<?php if (empty($inscrits)) { ?>

    <p>Aucun inscrit.</p>

<?php } ?>

<?php foreach ($inscrits as $inscrit) { ?>

    <p>
        <?= htmlspecialchars($inscrit["nom"]) ?>
        <?= htmlspecialchars($inscrit["prenom"]) ?>
        <?= htmlspecialchars($inscrit["email"]) ?>
    </p>

<?php } ?>

<a href="mes_activites.php">Retour</a>

<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>