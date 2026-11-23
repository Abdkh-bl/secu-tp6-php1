<?php
$etudiantsNote = array('JOHN' => 9, 'BOB' => 15.5, 'RAYANE' => 7, 'ROSIE' => 13);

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
        foreach ($etudiantsNote as $nom => $note) {
            if (estAdmissible($note)) {
                $couleur = "rgb(136,248,136)";
            } else {
                $couleur = "rgb(251,173,173)";
            }
            echo "<tr class='row' style='background-color: $couleur;'>";
            echo "<td class='etud'>$nom</td>";
            echo "<td class='note'>$note</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>