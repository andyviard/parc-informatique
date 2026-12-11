<?php
require 'connexion.php';
require 'commun.php';

$nom = '';
$categorie = '';
$idSalle = null;
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Récupérer les données du formulaire.
    $nom = texte($_POST, 'nom_equipement');
    $categorie = texte($_POST, 'categorie');
    $idSalle = filter_input(INPUT_POST, 'id_salle', FILTER_VALIDATE_INT);

    // 2. Vérifier la présence de valeurs valides.
    if ($nom === '' || $categorie === '' || !$idSalle || $idSalle < 1) {
        $erreur = 'Renseignez le nom, la catégorie et une salle valide.';
    } else {
        try {
            // 3. Préparer puis exécuter l'insertion.
            $sql = "INSERT INTO equipements (nom_equipement, categorie, id_salle) VALUES (?, ?, ?)";
            $requete = $pdo->prepare($sql);
            $requete->execute([$nom, $categorie, $idSalle]);

            // 4. Rediriger vers la liste : un rafraîchissement ne répète pas le POST.
            header('Location: equipements.php', true, 303);
            exit;
        } catch (PDOException $e) {
            $erreur = erreurEcriture($e);
        }
    }
}

// Lire les salles pour construire la liste déroulante du formulaire.
$salles = $pdo->query("SELECT * FROM salles ORDER BY id_salle")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter — Parc informatique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require 'menu.php'; ?>
<main class="conteneur">
    <section class="panneau formulaire">
        <h2>Ajouter un équipement</h2>
        <?php if ($erreur !== ''): ?><p class="erreur" role="alert"><?= h($erreur) ?></p><?php endif; ?>
        <form method="post" action="ajouter.php">
            <label for="nom">Nom de l'équipement</label>
            <input id="nom" name="nom_equipement" maxlength="40" value="<?= h($nom) ?>" required>
            <label for="categorie">Catégorie</label>
            <input id="categorie" name="categorie" maxlength="30" value="<?= h($categorie) ?>" required>
            <label for="salle">Salle</label>
            <select id="salle" name="id_salle" required>
                <option value="">Sélectionner une salle</option>
                <?php foreach ($salles as $salle): ?>
                    <option value="<?= h($salle['id_salle']) ?>" <?= (int) $salle['id_salle'] === $idSalle ? 'selected' : '' ?>><?= h($salle['code_salle']) ?> — <?= h($salle['usage_salle']) ?></option>
                <?php endforeach; ?>
            </select>
            <div class="actions"><button type="submit">Ajouter</button><a href="equipements.php">Annuler</a></div>
        </form>
    </section>
</main>
<footer class="conteneur">BTS CIEL · PHP / PDO / MariaDB</footer>
</body>
</html>
