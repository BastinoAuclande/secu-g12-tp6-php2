<?php
/**
 * deletePerson.php - Traitement de la suppression
 */

// Session (slide 8 du TP)
session_start();

// Superglobales $_POST (slide 6 du cours - formulaires)
$id = intval($_POST['id'] ?? 0);

// Conversion : l'ID affiché commence à 1, l'index du tableau à 0
$index = $id - 1;

// Validation serveur (slide 6 du cours)
if (isset($_SESSION['persons'][$index])) {
    // Suppression d'un élément (slide 4 du cours - tableaux)
    unset($_SESSION['persons'][$index]);

    // Réindexation du tableau (slide 4 du cours - tableaux)
    $_SESSION['persons'] = array_values($_SESSION['persons']);
}

// Redirection (page 9 du TP)
header('Location: index.php');
exit();
?>