<?php

session_start();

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
$sql = "SELECT libelle FROM categorie WHERE id_categorie = :id";

$requete = $pdo->prepare($sql);
$requete->execute(["id" => $activite["id_categorie"]]);

$categorie = $requete->fetch(PDO::FETCH_ASSOC);

$sql = "SELECT COUNT(*) FROM inscription WHERE id_activite = :id";

$requete = $pdo->prepare($sql);
$requete->execute(["id" => $id]);

$nombreInscrits = $requete->fetchColumn();

$placesRestantes = $activite["capacite"] - $nombreInscrits;

$titrePage = "Activité";

require __DIR__ . '/../src/inclusions/entete.php';

?>

<div class="container">

    <h1><?= htmlspecialchars($activite["titre"]) ?></h1>

    <p><?= htmlspecialchars($activite["description"]) ?></p>

    <p>Date : <?= htmlspecialchars($activite["date_activite"]) ?></p>

    <p>Lieu : <?= htmlspecialchars($activite["lieu"]) ?></p>

    <p>Capacité : <?= $activite["capacite"] ?></p>
    
    <p>Catégorie : <?= htmlspecialchars($categorie["libelle"]) ?></p>
    <p>Places restantes : <?= $placesRestantes ?></p>
    <p>État : <?= htmlspecialchars($activite["etat"]) ?></p>


    <?php if (isset($_SESSION["id_compte"])) { ?>

    <form action="inscription_activite.php" method="post">
        <input type="hidden" name="id_activite" value="<?= $id ?>">
        <button type="submit">S'inscrire</button>
    </form>

<?php } else { ?>

    <a href="login.php">Se connecter pour participer</a>

<?php } ?>

    <a href="activites.php">Retour</a>

</div>

<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>
