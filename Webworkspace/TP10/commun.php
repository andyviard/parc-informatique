<?php
// Protéger l'affichage HTML des données, y compris celles provenant de MariaDB.
function h($valeur) {
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

// Lire une valeur textuelle de formulaire, sans espaces aux extrémités.
function texte($source, $nom) {
    $valeur = $source[$nom] ?? '';
    return is_string($valeur) ? trim($valeur) : '';
}

// Message compréhensible pour les erreurs de contraintes MariaDB.
function erreurEcriture(PDOException $e) {
    $code = $e->errorInfo[1] ?? 0;
    if ($code == 1062) {
        return 'Nom déjà utilisé : la contrainte UNIQUE interdit ce doublon.';
    }
    if ($code == 1452) {
        return 'Salle inexistante : la contrainte de clé étrangère refuse cette valeur.';
    }
    return 'Écriture refusée par MariaDB (code : ' . $code . ').';
}
