
<?php
session_start();

$titrePage = 'Catalogue';

require_once __DIR__ . '/../src/bdd/bdd.php';

$sql = "SELECT * FROM categorie";
$requete = $pdo->query($sql);
$categories = $requete->fetchAll(PDO::FETCH_ASSOC);

$categorie = filter_input(INPUT_GET, "categorie", FILTER_VALIDATE_INT);

if ($categorie > 0) {

    $sql = "SELECT * FROM activite
            WHERE date_activite > NOW()
            AND id_categorie = :categorie
            ORDER BY date_activite ASC";

    $requete = $pdo->prepare($sql);
    $requete->execute(["categorie" => $categorie]);

} else {

    $sql = "SELECT * FROM activite
            WHERE date_activite > NOW()
            ORDER BY date_activite ASC";

    $requete = $pdo->query($sql);
}

$activites = $requete->fetchAll(PDO::FETCH_ASSOC);

require __DIR__ . '/../src/inclusions/entete.php';
?>

<main class="container py-5">
    <h1>Catalogue des activités</h1>
    <?php if (isset($_SESSION["id_compte"])) { ?>

    <p>Bonjour <?= htmlspecialchars($_SESSION["prenom"]) ?></p>
    <a href="creer_activite.php">Créer une activité</a>
    <a href="mes_activites.php">Mes activités</a>
    <a href="mes_inscriptions.php">Mes inscriptions</a>
    <a href="deconnexion.php">Se déconnecter</a>

<?php } else { ?>

    <a href="login.php">Se connecter</a>
    <a href="inscription.php">S'inscrire</a>

<?php } ?>

    <p class="text-secondary">Les nouvelles activités</p>

    <form method="get" action="activites.php" class="mb-4">

        <label for="categorie" class="form-label">
            Catégorie
        </label>

        <select name="categorie" id="categorie" class="form-select">

            <option value="0">Toutes les catégories</option>

            <?php foreach ($categories as $cat) { ?>

                <option value="<?= (int) $cat["id_categorie"] ?>"
                        <?php if ($categorie == $cat["id_categorie"]) {
                            echo "selected";
                        } ?>>

                    <?= htmlspecialchars($cat["libelle"]) ?>

                </option>

            <?php } ?>

        </select>

        <button type="submit" class="btn btn-primary mt-3">
            Filtrer
        </button>

        <a href="activites.php" class="btn btn-secondary mt-3">
            Réinitialiser
        </a>

    </form>

    <div class="catalogue row g-3">
        <?php if (empty($activites)): ?>
            <p>Aucune activité à venir.</p>
        <?php else: ?>

            <?php foreach ($activites as $activite): ?>
                <article class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        <div class="card-body">

                            <h2 class="h5">
                                <?= htmlspecialchars($activite['titre'], ENT_QUOTES, 'UTF-8') ?>
                            </h2>

                            <p>
                                <?= htmlspecialchars($activite['description'], ENT_QUOTES, 'UTF-8') ?>
                            </p>

                            <p class="mb-0">
                                <strong>
                                    <?= date('d/m/Y à H\hi', strtotime($activite['date_activite'])) ?>
                                </strong>
                            </p>

                            <p class="mb-0">
                                <?= htmlspecialchars($activite['lieu'], ENT_QUOTES, 'UTF-8') ?>
                                · <?= (int) $activite['capacite'] ?> places
                            </p>

                            <a href="activite.php?id=<?= (int) $activite['id'] ?>" class="btn btn-primary mt-3">
                                Voir la fiche
                            </a>

                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>

<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>
