<!DOCTYPE html>
<html lang="fr">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Formulaire PHP - Passage de variables</title>
</head>
<body>
 <h2>Formulaire de base</h2>
 <!-- Formulaire HTML -->
 <form action="" method="POST">
 <label for="nom">Nom :</label>
 <input type="text" id="nom" name="nom" required><br><br>
 <label for="age">Âge :</label>
 <input type="text" id="age" name="age" required><br><br>
 <label for="email">Email :</label>
 <input type="email" id="email" name="email" required><br><br>
 <label for="genre">Genre :</label>
 <select id="genre" name="genre" required>
 <option value="">Sélectionner...</option>
 <option value="homme">Homme</option>
 <option value="femme">Femme</option>
 <option value="autre">Autre</option>
 </select><br><br>
 <label for="interets">Intérêts :</label><br>
 <input type="checkbox" id="sport" name="interets[]" value="Sport">
Sport<br>
 <input type="checkbox" id="musique" name="interets[]"
value="Musique"> Musique<br>
 <input type="checkbox" id="lecture" name="interets[]"
value="Lecture"> Lecture<br><br>
 <input type="submit" value="Envoyer">
 </form>
 <!-- Traitement des données -->
 <?php
 if ($_SERVER["REQUEST_METHOD"] == "POST") {
 // Récupération des valeurs du formulaire$nom = htmlspecialchars($_POST['nom']);
        $age = (int)$_POST['age'];
        $email = htmlspecialchars($_POST['email']);
        $genre = htmlspecialchars($_POST['genre']);
        $interets = isset($_POST['interets']) ? $_POST['interets'] : [];
        // Affichage des valeurs
        echo "<h3>Résultats envoyés :</h3>";
        echo "Nom : " . $nom . "<br>";
        echo "Âge : " . $age . "<br>";
        echo "Email : " . $email . "<br>";
        echo "Genre : " . $genre . "<br>";
        echo "Intérêts : " . (!empty($interets) ? implode(", ", $interets) :
"Aucun") . "<br>";
 }
 ?>
</body>
</html>