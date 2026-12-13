<?php

$titrePage = "Connexion";

require __DIR__ . '/../src/inclusions/entete.php';

?>

    <h1>Connexion</h1>

    <form action="traitement_login.php" method="post">

        <label>Email</label>
        <input type="email" name="email">
        <br>

        <label>Mot de passe</label>
        <input type="password" name="mot_de_passe">
        <br>

        <button type="submit">Se connecter</button>

    </form>

    <a href="inscription.php">Créer un compte</a>

<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>