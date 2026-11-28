<?php
    // Ici on ouvre un script PHP avec la balise php ouvrante (vu dans le slide 58)
    // Les commentaires sur une ligne commencent par // (vu dans le slide 59)

    // Tableau associatif à deux niveaux : chaque serveur contient son propre tableau associatif (vu dans le slide 64)
    // status : 1 = online, 0 = offline
    $serveurs = [
        "api-01"   => ["cpu" => 45, "ram" => 60, "status" => 1],
        "api-02"   => ["cpu" => 92, "ram" => 78, "status" => 1],
        "db-prod"  => ["cpu" => 70, "ram" => 95, "status" => 1],
        "web-01"   => ["cpu" => 30, "ram" => 40, "status" => 1],
        "web-02"   => ["cpu" => 55, "ram" => 65, "status" => 0],
        "cache-01" => ["cpu" => 88, "ram" => 92, "status" => 1]
    ];

    // Déclaration et initialisation des variables du résumé (vu dans le slide 60)
    $total_online_servers = 0;
    $somme_scores = 0;
    $best_score = -1;
    $best_serv = "";

    // Fonction qui calcule le score d'un serveur (vu dans le slide 71)
    // Opérateurs arithmétiques - + / (vu dans le slide 66)
    function calculerScore($cpu, $ram)
    {
        return 100 - ($cpu + $ram) / 2;
    }

    // Fonction qui indique si un serveur est critique (vu dans le slide 71)
    // Opérateur logique || et opérateurs de comparaison > (vu dans le slide 66)
    function estCritique($cpu, $ram)
    {
        // Condition if / else (vu dans le slide 67)
        if ($cpu > 85 || $ram > 90) {
            return true;
        } else {
            return false;
        }
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP6 - Exercice 2</title>
</head>
<body>
    <!-- Le code PHP peut être mélangé avec du HTML (vu dans le slide 27) -->
    <table id="table1" border="1">
        <tr>
            <th>Serveur</th>
            <th>CPU%</th>
            <th>RAM%</th>
            <th>Status</th>
            <th>Score</th>
            <th>Etat</th>
        </tr>
        <?php
            // Boucle foreach pour parcourir le tableau associatif (clé => valeur) (vu dans le slide 69)
            foreach ($serveurs as $nom => $serveur) {

                // Accès aux valeurs d'un tableau associatif par leur clé (vu dans le slide 64)
                $cpu = $serveur["cpu"];
                $ram = $serveur["ram"];
                $status = $serveur["status"];

                // Appel de la fonction calculerScore() (vu dans le slide 71)
                $score = calculerScore($cpu, $ram);

                // Calcul de l'état avec if / elseif / else (vu dans le slide 67)
                if (estCritique($cpu, $ram)) {
                    $etat = "CRITIQUE";
                } elseif ($score >= 50) {
                    $etat = "OK";
                } else {
                    $etat = "ATTENTION";
                }

                // Choix de la couleur de fond : un serveur offline est toujours gris (vu dans le slide 67)
                if ($status == 0) {
                    $couleur = "rgb(200,200,200)"; // gris : offline
                } else {
                    // Structure switch sur l'état (vu dans le slide 68)
                    switch ($etat) {
                        case "CRITIQUE":
                            $couleur = "rgb(255,180,180)"; // rouge
                            break;
                        case "OK":
                            $couleur = "rgb(180,255,180)"; // vert
                            break;
                        default:
                            $couleur = "rgb(255,220,150)"; // orange : ATTENTION
                    }
                }

                // Texte du status avec l'opérateur ternaire (vu dans le slide 67)
                $statusTexte = ($status == 1) ? "online" : "offline";

                // Mise à jour du résumé : incrémentation ++ et affectation combinée += (vu dans le slide 66)
                if ($status == 1) {
                    $total_online_servers++;
                }
                $somme_scores += $score;

                // Recherche du meilleur score (vu dans le slide 67)
                if ($score > $best_score) {
                    $best_score = $score;
                    $best_serv = $nom;
                }

                // Affichage d'une ligne du tableau avec echo et concaténation avec "." (vu dans les slides 61 et 66)
                echo "<tr class='row' style='background-color: " . $couleur . ";'>";
                echo "<td class='serveur'>" . $nom . "</td>";
                echo "<td class='cpu'>" . $cpu . "</td>";
                echo "<td class='ram'>" . $ram . "</td>";
                echo "<td class='status'>" . $statusTexte . "</td>";
                echo "<td class='score'>" . $score . "</td>";
                echo "<td class='etat'>" . $etat . "</td>";
                echo "</tr>";
            }

            // Fonction native count() pour obtenir le nombre de serveurs (vu dans le slide 65)
            $moy_scores = $somme_scores / count($serveurs);
        ?>
    </table>

    <h3>Résumé</h3>
    <p>Serveurs online : <span id="total_online_servers"><?php echo $total_online_servers; ?></span></p>
    <!-- round() arrondit le score moyen à 2 chiffres après la virgule (fonction native, vu dans le slide 57) -->
    <p>Score moyen : <span id="moy_scores"><?php echo round($moy_scores, 2); ?></span></p>
    <p>Meilleur serveur : <span id="best_serv"><?php echo $best_serv . " (" . $best_score . ")"; ?></span></p>
</body>
</html>
