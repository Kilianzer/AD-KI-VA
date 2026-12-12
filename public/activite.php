
<?php

$titrePage = 'Détail de l’activité';

require_once __DIR__ . '/../src/bdd/bdd.php';

$id = $_GET['id'] ?? '';

if (!is_string($id) || !ctype_digit($id) || (int)$id <= 0) {
    $activite = null;
    $erreur = "L'identifiant de l'activité est invalide.";
} else {

    $sql = "SELECT id, titre, description, date_activite, lieu, capacite
            FROM activite
            WHERE id = :id";

    $requete = $pdo->prepare($sql);
    $requete->execute([
        'id' => (int)$id
    ]);

    $activite = $requete->fetch(PDO::FETCH_ASSOC);

    if (!$activite) {
        $erreur = "Cette activité n'existe pas.";
    } else {
        $erreur = null;
    }
}

require __DIR__ . '/../src/inclusions/entete.php';

?>

<main class="container py-5">

    <a href="activites.php" class="btn btn-outline-secondary mb-4">
        ← Retour au catalogue
    </a>

    <?php if ($erreur !== null): ?>

        <div class="alert alert-danger">
            <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
        </div>

    <?php else: ?>

        <div class="card shadow-sm">
            <div class="card-body p-4">

                <h1 class="mb-4">
                    <?= htmlspecialchars($activite['titre'], ENT_QUOTES, 'UTF-8') ?>
                </h1>

                <h2 class="h5">Description</h2>

                <p>
                    <?= nl2br(htmlspecialchars($activite['description'], ENT_QUOTES, 'UTF-8')) ?>
                </p>

                <hr>

                <p>
                    <strong>Date :</strong>
                    <?= date('d/m/Y à H\hi', strtotime($activite['date_activite'])) ?>
                </p>

                <p>
                    <strong>Lieu :</strong>
                    <?= htmlspecialchars($activite['lieu'], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <p>
                    <strong>Capacité maximale :</strong>
                    <?= (int)$activite['capacite'] ?> participants
                </p>

            </div>
        </div>

    <?php endif; ?>

</main>

<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>
