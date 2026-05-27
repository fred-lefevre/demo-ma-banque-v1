<?php
require_once __DIR__ .'/inc/outils.php';

$titre = "Démo ma_banque";

try {
    // Récupération du nombre de clients
    $pdo = connexionBdd();
    $stmt = $pdo->query("SELECT COUNT(*) AS nb FROM client");
    $resultat = $stmt->fetch();
    $nb_clients = $resultat['nb'];

    // Texte affiché pour accéder à la page des clients
    $msg_client = "{$nb_clients} clients";
    if ($nb_clients == 0) {
        $msg_client = "Aucun client";
    } elseif ($nb_clients == 1) {
        $msg_client = "1 client";
    }
} catch (Exception $e) {
    die("Echec de la récupération du nombre de clients : " . $e->getMessage());
}
?>
<!DOCTYPE HTML>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title><?= $titre ?></title>
</head>

<body>
    <h1><?= $titre ?></h1>
    <ul>
        <li><a href="./clients.php"><?= $msg_client ?></a></li>
    </ul>
</body>

</html>