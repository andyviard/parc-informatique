<?php
require 'connexion.php';
require 'commun.php';

// 1. Identifier l'équipement : GET à l'ouverture, POST lors de la validation.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id_equipement', FILTER_VALIDATE_INT);
} else {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
}
if (!$id || $id < 1) {
    http_response_code(400);
    exit('Identifiant invalide.');
}

// 2. Lire l'enregistrement à modifier.
$sql = "SELECT * FROM equipements WHERE id_equipement = ?";
$requete = $pdo->prepare($sql);
$requete->execute([$id]);
$equipement = $requete->fetch(PDO::FETCH_ASSOC);

if ($equipement === false) {
    http_response_code(404);
    exit('Équipement introuvable.');
}

$categorie = $equipement['categorie'];
$idSalle = (int) $equipement['id_salle'];
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 3. Récupérer les nouvelles valeurs.
    $categorie = texte($_POST, 'categorie');
    $idSalle = filter_input(INPUT_POST, 'id_salle', FILTER_VALIDATE_INT);

    if ($categorie === '' || !$idSalle || $idSalle < 1) {
        $erreur = 'Renseignez une catégorie et une salle valide.';
    } else {
        try {
            // 4. Mettre à jour uniquement l'équipement identifié.
            $sql = "UPDATE equipements SET categorie = ?, id_salle = ? WHERE id_equipement = ?";
            $requete = $pdo->prepare($sql);
            $requete->execute([$categorie, $idSalle, $id]);

            header('Location: equipements.php', true, 303);
            exit;
        } catch (PDOException $e) {
            $erreur = erreurEcriture($e);
        }
    }
}

// Lire les salles pour le formulaire prérempli.
$salles = $pdo->query("SELECT * FROM salles ORDER BY id_salle")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier — Parc informatique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require 'menu.php'; ?>
<main class="conteneur">
    <section class="panneau formulaire">
        <h2>Modifier un équipement</h2>
        <p>Équipement n°<?= h($id) ?> : <strong><?= h($equipement['nom_equipement']) ?></strong></p>
        <?php if ($erreur !== ''): ?><p class="erreur" role="alert"><?= h($erreur) ?></p><?php endif; ?>
        <form method="post" action="modifier.php">
            <input type="hidden" name="id_equipement" value="<?= h($id) ?>">
            <label for="categorie">Catégorie</label>
            <input id="categorie" name="categorie" maxlength="30" value="<?= h($categorie) ?>" required>
            <label for="salle">Salle</label>
            <select id="salle" name="id_salle" required>
                <option value="">Sélectionner une salle</option>
                <?php foreach ($salles as $salle): ?>
                    <option value="<?= h($salle['id_salle']) ?>" <?= (int) $salle['id_salle'] === $idSalle ? 'selected' : '' ?>><?= h($salle['code_salle']) ?> — <?= h($salle['usage_salle']) ?></option>
                <?php endforeach; ?>
            </select>
            <div class="actions"><button type="submit">Enregistrer</button><a href="equipements.php">Annuler</a></div>
        </form>
    </section>
</main>
<footer class="conteneur">BTS CIEL · PHP / PDO / MariaDB</footer>
</body>
</html>
