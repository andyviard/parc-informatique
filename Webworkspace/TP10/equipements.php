<?php
require 'connexion.php';
require 'commun.php';

// 1. Définir la requête SQL (aucune donnée extérieure dans cette requête).
$sql = "SELECT * FROM equipements";

// 2. Exécuter la requête.
$resultat = $pdo->query($sql);

// 3. Récupérer toutes les lignes dans un tableau associatif PHP.
$equipements = $resultat->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Équipements — Parc informatique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require 'menu.php'; ?>
<main class="conteneur">
    <section class="panneau">
        <div class="ligne-titre">
            <div><h2>Inventaire des équipements</h2><p><?= count($equipements) ?> résultat(s)</p></div>
            <a class="bouton" href="ajouter.php">Ajouter un équipement</a>
        </div>
        <p class="note">Les salles sont identifiées par leur clé étrangère. <a href="salles.php">Voir la correspondance des salles.</a></p>
        <?php require 'tableau_equipements.php'; ?>
    </section>
</main>
<footer class="conteneur">BTS CIEL · PHP / PDO / MariaDB</footer>
</body>
</html>
