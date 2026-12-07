<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 02 - Variables et concatenation</title>
</head>
<body>
    <h1>Exercice 02</h1>

    <?php
    $nom = "El Alaoui";
    $prenom = "Nadia";
    $age = 21;
    $formation = "informatique appliquée";

    $phrase = "Je m'appelle " . $prenom . " " . $nom . ", j'ai " . $age . " ans et je suis étudiante en " . $formation . ".";
    $phrase .= " J'apprends PHP.";

    echo "<p>" . $phrase . "</p>";

    $note = 12;
    $Note = 16;

    echo "<p>Valeur de note :  $note </p>";
    echo "<p>Valeur de Note :  $Note </p>";
    ?>
</body>
</html>