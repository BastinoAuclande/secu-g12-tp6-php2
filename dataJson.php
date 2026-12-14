<?php
/**
 * dataJson.php - Affichage JSON du tableau
 */

// Session (slide 8 du TP)
session_start();

// Récupération des données de session
$persons = $_SESSION['persons'] ?? [];

// Calcul total (slide 4 du cours - boucles)
$lignes = count($persons);
$points = 0;
foreach ($persons as $p) {
    $points += $p['points'];
}

// Construction du tableau à encoder
$data = [
    'data'   => $persons,
    'lignes' => $lignes,
    'points' => $points,
];

// Encodage JSON (slide 6 du cours - JSON)
header('Content-Type: application/json; charset=utf-8');
echo json_encode($data, JSON_PRETTY_PRINT);
?>