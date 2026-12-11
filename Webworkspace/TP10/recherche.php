<?php
require 'connexion.php';
require 'commun.php';

// 1. Récupérer le critère transmis par GET.
$critere = texte($_GET, 'critere');
$equipements = [];

if ($critere !== '') {
    // 2. Préparer la requête avec un paramètre.
    $sql = "SELECT * FROM equipements WHERE categorie = ?";
    $requete = $pdo->prepare($sql);

    // 3. Exécuter avec la valeur du formulaire.
    $requete->execute([$critere]);

    // 4. Récupérer les lignes.
    $equipements = $requete->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recherche — Parc informatique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require 'menu.php'; ?>
<main class="conteneur">
    <section class="panneau">
        <h2>Rechercher un équipement</h2>
        <form method="get" action="recherche.php" class="recherche">
            <div><label for="critere">Catégorie (ex. Ordinateur)</label>
            <input id="critere" name="critere" value="<?= h($critere) ?>" required></div>
            <button type="submit">Rechercher</button>
        </form>
        <?php if ($critere !== ''): ?>
            <p><?= count($equipements) ?> résultat(s) pour « <?= h($critere) ?> »</p>
            <?php require 'tableau_equipements.php'; ?>
        <?php else: ?>
            <p class="note">Saisissez un critère pour interroger la base.</p>
        <?php endif; ?>
    </section>
</main>
<footer class="conteneur">BTS CIEL · PHP / PDO / MariaDB</footer>
</body>
</html>
