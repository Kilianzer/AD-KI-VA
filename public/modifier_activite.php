<?php

session_start();

if (!isset($_SESSION["id_compte"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../src/bdd/bdd.php';

$titrePage = "Modifier une activité";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    echo "Identifiant invalide";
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

$activite = $requete->fetch(PDO::FETCH_ASSOC);

if (!$activite) {
    echo "Modification impossible";
    exit;
}

$sql = "SELECT * FROM categorie";

$requete = $pdo->query($sql);
$categories = $requete->fetchAll(PDO::FETCH_ASSOC);

require __DIR__ . '/../src/inclusions/entete.php';
?>

<h1>Modifier une activité</h1>

<form action="traitement_modifier_activite.php" method="post">

    <input type="hidden" name="id" value="<?= $id ?>">

    <label>Titre</label>
    <input type="text" name="titre"
           value="<?= htmlspecialchars($activite["titre"]) ?>">
    <br>

    <label>Description</label>
    <textarea name="description"><?= htmlspecialchars($activite["description"]) ?></textarea>
    <br>

    <label>Date</label>
    <input type="datetime-local" name="date_activite"
           value="<?= date('Y-m-d\TH:i', strtotime($activite["date_activite"])) ?>">
    <br>

    <label>Lieu</label>
    <input type="text" name="lieu"
           value="<?= htmlspecialchars($activite["lieu"]) ?>">
    <br>

    <label>Capacité</label>
    <input type="number" name="capacite"
           value="<?= $activite["capacite"] ?>">
    <br>

    <label>Catégorie</label>

    <select name="id_categorie">

        <?php foreach ($categories as $categorie) { ?>

            <option value="<?= $categorie["id_categorie"] ?>"
                <?php if ($categorie["id_categorie"] == $activite["id_categorie"]) {
                    echo "selected";
                } ?>>

                <?= htmlspecialchars($categorie["libelle"]) ?>

            </option>

        <?php } ?>

    </select>

    <br>

    <button type="submit">Modifier</button>

</form>

<a href="mes_activites.php">Retour</a>

<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>