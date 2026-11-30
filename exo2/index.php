<?php

// Tableau associatif contenant les informations des serveurs (slide 64)
$serveurs = array(
    'api-01'   => array('cpu' => 45, 'ram' => 60, 'status' => '1'),
    'api-02'   => array('cpu' => 92, 'ram' => 78, 'status' => '1'),
    'db-prod'  => array('cpu' => 70, 'ram' => 95, 'status' => '1'),
    'web-01'   => array('cpu' => 30, 'ram' => 40, 'status' => '1'),
    'web-02'   => array('cpu' => 55, 'ram' => 65, 'status' => '0'),
    'cache-01' => array('cpu' => 88, 'ram' => 92, 'status' => '1')
);

// Fonction qui calcule un score (slide 71)
function calculerScore($cpu, $ram) {
    return 100 - ($cpu + $ram) / 2;
}

// Fonction qui vérifie si le serveur est critique (slide 71)
function estCritique($cpu, $ram) {
    return $cpu > 85 || $ram > 90;
}

// Fonction qui détermine l'état du serveur (slide 71)
function obtenirEtat($cpu, $ram, $score) {

    // Condition (slide 67)
    if (estCritique($cpu, $ram)) {
        return "CRITIQUE";
    } elseif ($score >= 50) {
        return "OK";
    } else {
        return "ATTENTION";
    }
}

function obtenirCouleur($status, $cpu, $ram, $score) {

    // Utilisation de conditions if, elseif (slide 67)
    if ($status == "0") {
        return "rgb(200,200,200)";
    } elseif (estCritique($cpu, $ram)) {
        return "rgb(255,180,180)";
    } elseif ($score >= 50) {
        return "rgb(180,255,180)";
    } else {
        return "rgb(255,220,150)";
    }
}

$totalOnline = 0;
$sommeScores = 0;
$meilleurNom = "";
$meilleurScore = -1;

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Monitoring de serveurs</title>
</head>
<body>

    <table id="table1" border="1">
        <tr>
            <th>Serveur</th>
            <th>CPU%</th>
            <th>RAM%</th>
            <th>Status</th>
            <th>Score</th>
            <th>État</th>
        </tr>

        <?php

        // Boucle foreach pour parcourir tous les serveurs (slide 69)
        foreach ($serveurs as $nom => $infos) {

            $cpu = $infos['cpu'];
            $ram = $infos['ram'];
            $status = $infos['status'];

            // Appel des fonctions définies (slide 71)
            $score = calculerScore($cpu, $ram);
            $etat = obtenirEtat($cpu, $ram, $score);
            $couleur = obtenirCouleur($status, $cpu, $ram, $score);

            // Condition pour savoir si le serveur est en ligne (slide 67)
            if ($status == "1") {
                $texteStatus = "online";
                $totalOnline++;
            } else {
                $texteStatus = "offline";
            }

            // On additionne les scores pour calculer la moyenne
            $sommeScores += $score;

            // Recherche du meilleur score
            if ($score > $meilleurScore) {
                $meilleurScore = $score;
                $meilleurNom = $nom;
            }

            // Affichage d'une ligne du tableau avec echo (slide 25)
            echo "<tr class='row' style='background-color: $couleur;'>";
            echo "<td class='serveur'>$nom</td>";
            echo "<td class='cpu'>$cpu</td>";
            echo "<td class='ram'>$ram</td>";
            echo "<td class='status'>$texteStatus</td>";
            echo "<td class='score'>$score</td>";
            echo "<td class='etat'>$etat</td>";
            echo "</tr>";
        }

        $moyenne = $sommeScores / count($serveurs);

        ?>

    </table>

    <h3>Résumé</h3>

    <p>Serveurs online: <span id="total_online_servers"><?php echo $totalOnline; ?></span></p>

    <p>Score moyen: <span id="moy_scores"><?php echo $moyenne; ?></span></p>

    <p>Meilleur serveur: <span id="best_serv"><?php echo $meilleurNom . " (" . $meilleurScore . ")"; ?></span></p>

</body>
</html>
