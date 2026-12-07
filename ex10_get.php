<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Traitement GET - Exercice 10</title>
</head>
<body>
    <h1>Traitement GET</h1>

    <?php
    if (!isset($_GET["nom"], $_GET["prenom"], $_GET["groupe"])) {
        echo "<p>Aucune donnee recue. Veuillez remplir le formulaire GET.</p>";
    } else {
        $nom = trim($_GET["nom"]);
        $prenom = trim($_GET["prenom"]);
        $groupe = trim($_GET["groupe"]);

        if ($nom === "" || $prenom === "" || $groupe === "") {
            echo "<p>Erreur : tous les champs (nom, prenom, groupe) sont obligatoires.</p>";
        } else {
            $nomSafe = htmlspecialchars($nom, ENT_QUOTES, "UTF-8");
            $prenomSafe = htmlspecialchars($prenom, ENT_QUOTES, "UTF-8");
            $groupeSafe = htmlspecialchars($groupe, ENT_QUOTES, "UTF-8");

            echo "<p>Bienvenue " . $prenomSafe . " " . $nomSafe . " (Groupe : " . $groupeSafe . ").</p>";
        }
    }
    ?>

    <p><a href="ex10_get.html">Retour au formulaire GET</a></p>
</body>
</html>