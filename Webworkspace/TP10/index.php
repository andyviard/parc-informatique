<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Accueil — Parc informatique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require 'menu.php'; ?>
<main class="conteneur">
    <section class="panneau">
        <p class="surtitre">Inventaire du BTS CIEL</p>
        <h2>Bienvenue dans l'application de gestion du parc</h2>
        <p>Consultez les équipements et les salles, recherchez du matériel, ajoutez ou modifiez un équipement.</p>
        <p>Cette page d'accueil ne fait aucune requête SQL.</p>
        <a class="bouton" href="equipements.php">Consulter les équipements</a>
    </section>
    <div class="cartes">
        <section class="panneau"><h3>Équipements</h3><p>Inventaire et modification.</p><a href="equipements.php">Ouvrir l'inventaire</a></section>
        <section class="panneau"><h3>Salles</h3><p>Référentiel des locaux.</p><a href="salles.php">Consulter les salles</a></section>
        <section class="panneau"><h3>Recherche</h3><p>Filtrer les équipements.</p><a href="recherche.php">Rechercher</a></section>
    </div>
</main>
<footer class="conteneur">BTS CIEL · PHP / PDO / MariaDB</footer>
</body>
</html>
