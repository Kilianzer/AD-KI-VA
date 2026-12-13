<?php

session_start();

if (!isset($_SESSION["id_compte"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../src/bdd/bdd.php';

$titrePage = "Mes inscriptions";

$sql = "SELECT * FROM activite
        WHERE id IN (
            SELECT id_activite FROM inscription
            WHERE id_compte = :id
        )
        ORDER BY date_activite ASC";

$requete = $pdo->prepare($sql);
$requete->execute(["id" => $_SESSION["id_compte"]]);

$activites = $requete->fetchAll(PDO::FETCH_ASSOC);

require __DIR__ . '/../src/inclusions/entete.php';
?>

<h1>Mes inscriptions</h1>

<?php if (empty($activites)) { ?>

    <p>Vous n'avez aucune inscription.</p>

<?php } ?>

<?php foreach ($activites as $activite) { ?>

    <h2><?= htmlspecialchars($activite["titre"]) ?></h2>

    <p>Date : <?= htmlspecialchars($activite["date_activite"]) ?></p>

    <p>Lieu : <?= htmlspecialchars($activite["lieu"]) ?></p>

    <p>Etat : <?= htmlspecialchars($activite["etat"]) ?></p>

    <a href="activite.php?id=<?= (int) $activite["id"] ?>">
        Voir la fiche
    </a>

    <?php if ($activite["etat"] === "ouverte"
    && strtotime($activite["date_activite"]) > time()) { ?>

    <form action="desistement.php" method="post">
        <input type="hidden" name="id_activite" value="<?= $activite["id"] ?>">
        <button type="submit">Se désister</button>
    </form>

<?php } ?>

<?php } ?>

<br>
<a href="activites.php">Retour au catalogue</a>

<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>