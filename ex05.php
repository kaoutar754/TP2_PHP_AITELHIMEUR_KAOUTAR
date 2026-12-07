<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 05 - Conditions if / elseif / else</title>
</head>
<body>
    <h1>Exercice 05</h1>

    <?php
    $moyenne = 10;

    if ($moyenne < 0 || $moyenne > 20) {
        $message = "Note invalide";
    } elseif ($moyenne < 10) {
        $message = "Non valide";
    } elseif ($moyenne < 12) {
        $message = "Passable";
    } elseif ($moyenne < 14) {
        $message = "Assez bien";
    } elseif ($moyenne < 16) {
        $message = "Bien";
    } else {
        $message = "Tres bien";
    }
    ?>

    <p>Moyenne testee : <?= $moyenne ?></p>
    <p>Resultat : <?= $message ?></p>
</body>
</html>