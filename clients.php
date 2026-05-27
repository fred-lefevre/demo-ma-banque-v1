<?php
require_once __DIR__ .'/inc/outils.php';

$titre = "Clients";

try {
    // Récupération de la liste triée des clients dans le tableau $les_clients
    $pdo = connexionBdd();
    $sql = "SELECT id_client, nom, email FROM client ORDER BY id_client ASC";
    $stmt = $pdo->query($sql);
    $les_clients = $stmt->fetchAll();

    // Calcul du nombre de clients
    $nb_clients = count($les_clients);
} catch (Exception $e) {
    die("Echec de la récupération des informations des clients : " . $e->getMessage());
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
    <form action="./client-creer-demande.php" method="get">
        <button type="submit">Créer</button>
    </form>
    <hr>
    <?php if ($nb_clients == 0): ?>
        <p>Aucun client</p>
    <?php else: ?>
        <p><?= $nb_clients ?> clients</p>
        <table>
            <thead>
                <tr>
                    <th>Identificateur</th>
                    <th>Nom</th>
                    <th>Adresse mail</th>
                    <th></th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($les_clients as $un_client) : ?>
                    <tr>
                        <td><?= $un_client['id_client'] ?></td>
                        <td><?= $un_client['nom']  ?></td>
                        <td><?= $un_client['email']  ?></td>
                        <td>
                            <form action="./client-modifier-demande.php" method="post">
                                <input type="hidden" name="id_client" value="<?= $un_client['id_client'] ?>">
                                <button type="submit">Modifier</button>
                            </form>
                        </td>
                        <td>
                            <form action="./client-supprimer-demande.php" method="post">
                                <input type="hidden" name="id_client" value="<?= $un_client['id_client'] ?>">
                                <button type="submit">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach;  ?>
            </tbody>
        </table>
    <?php endif; ?>
    <hr>
    <ul>
        <li><a href="./index.php">Accueil</a></li>
    </ul>
</body>

</html>