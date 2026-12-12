
<?php
session_start();

$titrePage = 'Catalogue';

require_once __DIR__ . '/../src/bdd/bdd.php';

$sql = "SELECT id, titre, description, date_activite, lieu, capacite
        FROM activite
        WHERE date_activite > NOW()
        ORDER BY date_activite ASC";

$requete = $pdo->query($sql);
$activites = $requete->fetchAll(PDO::FETCH_ASSOC);

require __DIR__ . '/../src/inclusions/entete.php';
?>

<main class="container py-5">
    <h1>Catalogue des activités</h1>
    <?php if (isset($_SESSION["id_compte"])) { ?>

    <p>Bonjour <?= htmlspecialchars($_SESSION["prenom"]) ?></p>
    <a href="deconnexion.php">Se déconnecter</a>

<?php } else { ?>

    <a href="login.php">Se connecter</a>
    <a href="inscription.php">S'inscrire</a>

<?php } ?>

    <p class="text-secondary">Les nouvelles activités</p>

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
