<?php
/**
 * index.php - Page principale
 */

// Session (slide 8 du TP)
session_start();

// Initialisation des données en session (slide 8 du TP)
if (!isset($_SESSION['persons'])) {
    $_SESSION['persons'] = [
        ['nom' => 'nom1', 'prenom' => 'prenom1', 'points' => 5],
        ['nom' => 'nom2', 'prenom' => 'prenom2', 'points' => 10],
        ['nom' => 'nom3', 'prenom' => 'prenom3', 'points' => 15],
    ];
}

// Calcul lignes et total (slide 4 du cours - boucles)
$persons = $_SESSION['persons'];
$lignes  = count($persons);
$points  = 0;
foreach ($persons as $p) {
    $points += $p['points'];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP6 - PHP (part 2)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Formulaire HTML (slide 6 du cours) avec id="formAddTop" -->
    <form action="addPerson.php" method="post" class="form-add" id="formAddTop">
        <label for="nom">Nom:</label>
        <input type="text" name="nom" id="nom" required>

        <label for="prenom">Prénom:</label>
        <input type="text" name="prenom" id="prenom" required>

        <label for="points">Points:</label>
        <input type="number" name="points" id="points" required>

        <!-- Bouton Ajouter du haut -->
        <input type="submit" value="Ajouter" id="btnAjouter">
    </form>

    <!-- Tableau (page 6 du TP) -->
    <table id="tablePersons">
        <thead>
            <tr>
                <th class="col_number">N°</th>
                <th class="col_text">Nom</th>
                <th class="col_text">Prénom</th>
                <th class="col_number">Points</th>
                <th class="col_chkbox">Select</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Boucle d'affichage (slide 4 du cours)
            $i = 1;
            foreach ($persons as $index => $personne):
            ?>
            <tr class="row">
                <td class="col_number"><?php echo $i; ?></td>
                <td class="col_text"><?php echo htmlspecialchars($personne['nom']); ?></td>
                <td class="col_text"><?php echo htmlspecialchars($personne['prenom']); ?></td>
                <td class="col_number"><?php echo $personne['points']; ?></td>
                <td class="col_chkbox">
                    <input type="checkbox" name="select[]" value="<?php echo $index; ?>">
                </td>
            </tr>
            <?php
                $i++;
            endforeach;
            ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4"><?php echo $lignes; ?> ligne(s)</td>
                <td>Total point(s)= <?php echo $points; ?></td>
            </tr>
        </tfoot>
    </table>

    <!-- Boutons de contrôle (page 10 du TP) -->
    <div class="controls">
        <a href="dataJson.php" id="p1" class="btn btn-console">Console Tableau</a>
        <a href="formDelete.php" id="p3" class="btn btn-delete">Supprimer</a>

        <!-- Bouton vert Ajouter : soumet le formulaire du haut (form="formAddTop") -->
        <button type="submit" form="formAddTop" id="p2" class="btn btn-add">Ajouter</button>
    </div>

</body>
</html>