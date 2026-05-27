<?php
require_once __DIR__ .'/inc/outils.php';

$titre = "Demande de création d'un client";
?>
<!DOCTYPE HTML>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title><?= $titre ?></title>
</head>

<body>
    <h1><?= $titre ?></h1>
    <hr>
    <form action="./client-creer.php" method="post">
        Nouveau client<br>
        <label for="nom">Nom :</label> <input type="text" id="nom" name="nom" maxlength="100" required><br>
        <label for="email">Email :</label> <input type="email" id="email" name="email" maxlength="100" required>
        <button type="submit">Créer</button>
        <button type="button" onclick="history.back();">Annuler</button>
    </form>
    <hr>
</body>

</html>