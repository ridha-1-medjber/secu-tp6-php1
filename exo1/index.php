<?php
    // Ici on ouvre un script PHP avec la balise php ouvrante (vu dans le slide 58)
    // Les commentaires sur une ligne commencent par // (vu dans le slide 59)

    // Déclaration d'un tableau associatif : clé = nom de l'étudiant, valeur = note (vu dans le slide 64)
    $etudiantsNote = [
        "JOHN"   => 9,
        "BOB"    => 15.5,
        "RAYANE" => 7,
        "ROSIE"  => 13
    ];

    // Déclaration d'une fonction avec un paramètre et une valeur de retour (vu dans le slide 71)
    function estAdmissible($note)
    {
        // Condition if / else (vu dans le slide 67) avec l'opérateur de comparaison >= (vu dans le slide 66)
        if ($note >= 10) {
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
    <title>TP6 - Exercice 1</title>
</head>
<body>
    <!-- Le code PHP peut être mélangé avec du HTML (vu dans le slide 27) -->
    <table id="table1" border="1">
        <tr>
            <th>Etudiant</th>
            <th>Note</th>
        </tr>
        <?php
            // Boucle foreach pour parcourir le tableau associatif (clé => valeur) (vu dans le slide 69)
            foreach ($etudiantsNote as $nom => $note) {

                // Appel de la fonction estAdmissible() dans une condition if / else (vu dans les slides 67 et 71)
                if (estAdmissible($note)) {
                    // Affectation d'une chaîne de caractères à une variable (vu dans le slide 60)
                    $couleur = "rgb(136,248,136)"; // vert : admissible
                } else {
                    $couleur = "rgb(251,173,173)"; // rouge : non admissible
                }

                // Affichage d'une ligne du tableau avec echo et concaténation avec "." (vu dans les slides 61 et 66)
                echo "<tr class='row' style='background-color: " . $couleur . ";'>";
                echo "<td class='etud'>" . $nom . "</td>";
                echo "<td class='note'>" . $note . "</td>";
                echo "</tr>";
            }
        ?>
    </table>
</body>
</html>
