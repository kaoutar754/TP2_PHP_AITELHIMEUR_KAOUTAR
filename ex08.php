<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 08 - Boucles et controle des iterations</title>
</head>
<body>
    <h1>Exercice 08</h1>

    <section>
        <h2>Partie 1 : Nombres pairs </h2>
        <p>
            <?php
            $n = 0;
            while ($n <= 20) {
                if ($n % 2 === 0) {
                    if ($n === 10) {
                        echo "<strong>" . $n . "</strong> ";
                    } else {
                        echo $n . " ";
                    }
                }
                $n++;
            }
            ?>
        </p>
    </section>

    <section>
        <h2>Partie 2 </h2>
        <?php
        $compteur = 5;
        $executionsWhile = 0;

        while ($compteur < 5) {
            $executionsWhile++;
            $compteur++;
        }

        $compteur = 5;
        $executionsDoWhile = 0;

        do {
            $executionsDoWhile++;
            $compteur++;
        } while ($compteur < 5);
        ?>
        <p>Nombre d'executions avec while : <?= $executionsWhile ?></p>
        <p>Nombre d'executions avec do-while : <?= $executionsDoWhile ?></p>
    </section>

    <section>
        <h2>Partie 3 </h2>
        <p>
            <?php
            for ($i = 1; $i <= 20; $i++) {
                if ($i >= 16) {
                    break;
                }
                if ($i % 3 === 0) {
                    continue;
                }
                echo $i . " ";
            }
            ?>
        </p>
    </section>
</body>
</html>