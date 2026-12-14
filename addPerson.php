<?php
/**
 * addPerson.php - Traitement de l'ajout
 */

// Session (slide 8 du TP)
session_start();

// Superglobales $_POST (slide 6 du cours - formulaires)
$nom    = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$points = intval($_POST['points'] ?? 0);

// Validation serveur (slide 6 du cours)
if ($nom !== '' && $prenom !== '' && $points >= 0) {
    // Ajout dans le tableau en session (slide 4 du cours - tableaux)
    $_SESSION['persons'][] = [
        'nom'    => $nom,
        'prenom' => $prenom,
        'points' => $points,
    ];
}

// Redirection (page 8 du TP)
header('Location: index.php');
exit();
?>