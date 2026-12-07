<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Traitement POST - Exercice 10</title>
</head>
<body>
    <h1>Traitement POST</h1>

    <?php
    if (!isset($_POST["nom"], $_POST["prenom"], $_POST["groupe"])) {
        echo "<p>Aucune donnee recue. Veuillez soumettre le formulaire POST.</p>";
    } else {
        $nom = trim($_POST["nom"]);
        $prenom = trim($_POST["prenom"]);
        $groupe = trim($_POST["groupe"]);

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

    <p><a href="ex10_post.html">Retour au formulaire POST</a></p>
</body>
</html>