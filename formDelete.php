<?php
/**
 * formDelete.php - Page de suppression (même layout que index.php)
 */

// Session (slide 8 du TP)
session_start();

// Récupération des données de session
$persons = $_SESSION['persons'] ?? [];
$lignes = count($persons);
$points = 0;
foreach ($persons as $p) {
    $points += $p['points'];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP6 - Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Même formulaire du haut que index.php (slide 6 du cours) -->
    <form action="addPerson.php" method="post" class="form-add">
        <label for="nom">Nom:</label>
        <input type="text" name="nom" id="nom" required>

        <label for="prenom">Prénom:</label>
        <input type="text" name="prenom" id="prenom" required>

        <label for="points">Points:</label>
        <input type="number" name="points" id="points" required>

        <input type="submit" value="Ajouter" id="btnAjouter">
    </form>

    <!-- Même tableau que index.php (page 6 du TP) -->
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

    <!-- Mêmes boutons de contrôle (page 10 du TP) -->
    <div class="controls">
        <a href="dataJson.php" id="p1" class="btn btn-console">Console Tableau</a>
        <a href="formDelete.php" id="p3" class="btn btn-delete">Supprimer</a>
        <a href="formAdd.php" id="p2" class="btn btn-add">Ajouter</a>
    </div>

    <!-- Formulaire de suppression spécifique (page 9 du TP) -->
    <form action="deletePerson.php" method="post" class="form-delete">
        <label for="id">ID:</label>
        <input type="number" name="id" id="id" required><br><br>

        <input type="submit" value="Supprimer" class="btn btn-delete">
        <a href="index.php" class="btn btn-cancel">Annuler</a>
    </form>

    <p><a href="index.php">Consultez l'index</a></p>

</body>
</html>