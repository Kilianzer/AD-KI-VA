<?php
$titrePage = 'Catalogue';

require_once __DIR__ . '/../src/bdd/bdd.php';

$sql = "SELECT id, titre, description, date_activite, lieu, capacite FROM activite WHERE date_activite > NOW()";

$requete = $pdo->query($sql);
$activites = $requete->fetchAll(PDO::FETCH_ASSOC);

require __DIR__ . '/../src/inclusions/entete.php';

if (empty($activites)) {
    echo "Aucune activité à venir.";
} else {
    foreach ($activites as $activite) {
        echo "<h2>" . htmlspecialchars($activite['titre']) . "</h2>";
        echo "<p>" . htmlspecialchars($activite['description']) . "</p>";
        echo "<p>" . htmlspecialchars($activite['lieu']) . "</p>";
    }
}
?>

<main class="container py-5">
    <h1>Catalogue des activités</h1>
    <p class="text-secondary">Les nouvelles activités</p>
    <div class="catalogue row g-3">
        <?php foreach ($activites as $activite): ?>
            <article class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h2 class="h5"><?= htmlspecialchars($activite['titre'], ENT_QUOTES, 'UTF-8') ?></h2>
                        <p><?= htmlspecialchars($activite['description'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p class="mb-0"><strong><?= date('d/m/Y à H\hi', strtotime($activite['date_activite'])) ?></strong></p>
                        <p class="mb-0"><?= htmlspecialchars($activite['lieu'], ENT_QUOTES, 'UTF-8') ?> · <?= (int) $activite['capacite'] ?> places</p>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</main>
<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>
