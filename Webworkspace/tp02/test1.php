<?php
// Déclaration de variables
$prenom = "Alice";
$age = 25;

// Afficher un message personnalisé
echo "Bonjour, " . $prenom . "! Tu as " . $age . " ans.";

// Condition
if ($age >= 18) {
    echo "Tu es majeur.";
} else {
    echo "Tu es mineur.";
}
?>