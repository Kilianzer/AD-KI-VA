<?php

session_start();

if (!isset($_SESSION["id_compte"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../src/bdd/bdd.php';

$titrePage = "Mes activités";

$sql = "SELECT * FROM activite
        WHERE id_organisateur = :id
        ORDER BY date_activite ASC";

$requete = $pdo->prepare($sql);
$requete->execute(["id" => $_SESSION["id_compte"]]);

$activites = $requete->fetchAll(PDO::FETCH_ASSOC);

require __DIR__ . '/../src/inclusions/entete.php';
?>

<h1>Mes activités</h1>

<?php if (empty($activites)) { ?>

    <p>Vous n'avez créé aucune activité.</p>

<?php } ?>

<?php foreach ($activites as $activite) { ?>

    <h2><?= htmlspecialchars($activite["titre"]) ?></h2>

    <p>Date : <?= htmlspecialchars($activite["date_activite"]) ?></p>

    <p>Lieu : <?= htmlspecialchars($activite["lieu"]) ?></p>

    <p>Capacité : <?= $activite["capacite"] ?></p>

    <p>Etat : <?= htmlspecialchars($activite["etat"]) ?></p>
    <a href="inscrits.php?id=<?= $activite["id"] ?>">
    Voir les inscrits</a>

    <?php if ($activite["etat"] === "ouverte"
    && strtotime($activite["date_activite"]) > time()) { ?>

    <a href="modifier_activite.php?id=<?= $activite["id"] ?>">
        Modifier
    </a>

    <form action="annuler_activite.php" method="post">

    <input type="hidden" name="id" value="<?= $activite["id"] ?>">

    <button type="submit">Annuler</button>

</form>

<?php } ?>

<?php } ?>

<a href="activites.php">Retour au catalogue</a>

<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>