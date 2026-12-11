<?php
require 'connexion.php';
require 'commun.php';
$sql = "SELECT * FROM salles ORDER BY id_salle";
$salles = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Salles — Parc informatique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require 'menu.php'; ?>
<main class="conteneur">
    <section class="panneau">
        <h2>Référentiel des salles</h2>
        <p><?= count($salles) ?> salle(s)</p>
        <div class="table-conteneur">
        <table>
            <thead><tr><th>ID salle</th><th>Code</th><th>Étage</th><th>Usage</th></tr></thead>
            <tbody>
            <?php foreach ($salles as $salle): ?>
                <tr>
                    <td><?= h($salle['id_salle']) ?></td>
                    <td><?= h($salle['code_salle']) ?></td>
                    <td><?= h($salle['etage']) ?></td>
                    <td><?= h($salle['usage_salle']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </section>
</main>
<footer class="conteneur">BTS CIEL · PHP / PDO / MariaDB</footer>
</body>
</html>
