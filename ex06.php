<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 06 - switch et date()</title>
</head>
<body>
    <h1>Exercice 06</h1>

    <?php
    $numeroMois = 3;

    switch ($numeroMois) {
        case 1:
            $nomMois = "Janvier";
            break;
        case 2:
            $nomMois = "Fevrier";
            break;
        case 3:
            $nomMois = "Mars";
            break;
        case 4:
            $nomMois = "Avril";
            break;
        case 5:
            $nomMois = "Mai";
            break;
        case 6:
            $nomMois = "Juin";
            break;
        case 7:
            $nomMois = "Juillet";
            break;
        case 8:
            $nomMois = "Aout";
            break;
        case 9:
            $nomMois = "Septembre";
            break;
        case 10:
            $nomMois = "Octobre";
            break;
        case 11:
            $nomMois = "Novembre";
            break;
        case 12:
            $nomMois = "Decembre";
            break;
        default:
            $nomMois = "Numero de mois invalide";
            break;
    }
    ?>

    <p>Numero testé : <?= $numeroMois ?> : <?= $nomMois ?></p>

    <?php
    //question 5
    $moisCourant = (int) date("m");

    switch ($moisCourant) {
        case 1:
            $nomMoisCourant = "Janvier";
            break;
        case 2:
            $nomMoisCourant = "Fevrier";
            break;
        case 3:
            $nomMoisCourant = "Mars";
            break;
        case 4:
            $nomMoisCourant = "Avril";
            break;
        case 5:
            $nomMoisCourant = "Mai";
            break;
        case 6:
            $nomMoisCourant = "Juin";
            break;
        case 7:
            $nomMoisCourant = "Juillet";
            break;
        case 8:
            $nomMoisCourant = "Aout";
            break;
        case 9:
            $nomMoisCourant = "Septembre";
            break;
        case 10:
            $nomMoisCourant = "Octobre";
            break;
        case 11:
            $nomMoisCourant = "Novembre";
            break;
        case 12:
            $nomMoisCourant = "Decembre";
            break;
        default:
            $nomMoisCourant = "Numero de mois invalide";
            break;
    }
    ?>

    <p>Mois courant du serveur <?= $moisCourant ?> : <?= $nomMoisCourant ?></p>
</body>
</html>