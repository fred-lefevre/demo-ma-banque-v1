<?php
require_once __DIR__ .'/inc/outils.php';

$titre = "Demande de suppression d'un client";

try {
    // Récupération des entrées
    $id_client = trim($_POST['id_client'] ?? '');

    // Récuperation du nom du client devant être supprimé
    $pdo = connexionBdd();
    $sql = "SELECT nom FROM client WHERE id_client = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $id_client, PDO::PARAM_INT);
    $stmt->execute();
    $info = $stmt->fetch();
} catch (Exception $e) {
    die("Echec de la récupération des informations du client d'id {$id_client} : " . $e->getMessage());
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
    <hr>
    <p>Confirmez-vous la demande de suppression du client <?= $info['nom'] ?> d'identificateur <?= $id_client ?> ?</p>
    <form action="./client-supprimer.php" method="post">
        <input type="hidden" name="id_client" value="<?= $id_client ?>">
        <button type="submit">Oui</button>
        <button type="button" onclick="history.back();">Annuler</button>
    </form>
    <hr>
</body>

</html>