<?php
$titrePage = "Inscription";
require __DIR__ . '/../src/inclusions/entete.php';
?>

<h1>Inscription</h1>

<form action="traitement_inscription.php" method="post">

    <label>Nom</label>
    <input type="text" name="nom">
    <br>

    <label>Prénom</label>
    <input type="text" name="prenom">
    <br>

    <label>Email</label>
    <input type="email" name="email">
    <br>

    <label>Mot de passe</label>
    <input type="password" name="mot_de_passe">
    <br>

    <button type="submit">S'inscrire</button>

</form>

<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>