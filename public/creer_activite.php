<?php

session_start();

if (!isset($_SESSION["id_compte"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../src/bdd/bdd.php';

$titrePage = "Créer une activité";

$sql = "SELECT * FROM categorie";

$requete = $pdo->query($sql);
$categories = $requete->fetchAll(PDO::FETCH_ASSOC);

require __DIR__ . '/../src/inclusions/entete.php';
?>

<h1>Créer une activité</h1>

<form action="traitement_creer_activite.php" method="post">

    <label>Titre</label>
    <input type="text" name="titre">
    <br>

    <label>Description</label>
    <textarea name="description"></textarea>
    <br>

    <label>Date</label>
    <input type="datetime-local" name="date_activite">
    <br>

    <label>Lieu</label>
    <input type="text" name="lieu">
    <br>

    <label>Capacité</label>
    <input type="number" name="capacite">
    <br>

    <label>Catégorie</label>

    <select name="id_categorie">
        <?php foreach ($categories as $categorie) { ?>

            <option value="<?= $categorie["id_categorie"] ?>">
                <?= htmlspecialchars($categorie["libelle"]) ?>
            </option>

        <?php } ?>
    </select>

    <br>

    <button type="submit">Créer</button>

</form>

<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>