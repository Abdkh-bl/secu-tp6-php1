<?php
// Tableau associatif vu dans le cours (slide 64)
$etudiantsNote = array('JOHN' => 9, 'BOB' => 15.5, 'RAYANE' => 7, 'ROSIE' => 13);
// Fonction vue dans le cours (slide 71)
function estAdmissible($note) {
    return $note >= 10;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Etudiants-Note</title>
</head>
<body>
    <table id="table1" border="1">
        <tr>
            <th>Etudiant</th>
            <th>Note</th>
        </tr>
        <?php
// Ici on utilise une boucle foreach pour parcourir le tableau (slide 69)
        foreach ($etudiantsNote as $nom => $note) {
            // Ici on utilise une condition if/else (slide 67)
            if (estAdmissible($note)) {
                $couleur = "rgb(136,248,136)";
            } else {
                $couleur = "rgb(251,173,173)";
            }
            // echo sert à afficher du contenu HTML (slide 25)
            echo "<tr class='row' style='background-color: $couleur;'>";
            echo "<td class='etud'>$nom</td>";
            echo "<td class='note'>$note</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
