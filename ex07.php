<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 07 - Boucles for et boucles imbriquees</title>
</head>
<body>
    <h1>Exercice 07</h1>

    <section>
        <h2>Table de multiplication</h2>
        <?php
        $nombre = 7;

        for ($i = 1; $i <= 10; $i++) {
            $resultat = $nombre * $i;
            echo $nombre . " x " . $i . " = " . $resultat . "<br>";
        }
        ?>
    </section>

    <section>
        <h2>Pyramide d'etoiles</h2>
        <pre><?php
        $lignes = 6;

        for ($ligne = 1; $ligne <= $lignes; $ligne++) {
            for ($etoile = 1; $etoile <= $ligne; $etoile++) {
                echo "*";
            }
            echo "\n";
        }
        ?></pre>
    </section>
</body>
</html>