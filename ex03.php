<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 03 - Constantes et calculs</title>
</head>
<body>
    <h1>Exercice 03</h1>

    <?php
    define("TAUX_TVA", 20);
    define("DEVISE", "MAD");

    $prixUnitaireHT = 60;
    $quantite = 3;

    $totalHT = $prixUnitaireHT * $quantite;
    $montantTVA = $totalHT * TAUX_TVA / 100;
    $totalTTC = $totalHT + $montantTVA;
    $totalTTC += 15;

    $estDefinie = defined("TAUX_TVA") ? "Oui" : "Non";
    ?>

    <p>Constante TAUX_TVA definie : <?= $estDefinie ?></p>

    <ul>
        <li>Prix unitaire HT : <?= $prixUnitaireHT ?> <?= DEVISE ?></li>
        <li>Quantite : <?= $quantite ?></li>
        <li>Total HT : <?= $totalHT ?> <?= DEVISE ?></li>
        <li>Montant TVA (<?= TAUX_TVA ?>%) : <?= $montantTVA ?> <?= DEVISE ?></li>
        <li>Total TTC (avant livraison) : <?= $totalTTC - 15 ?> <?= DEVISE ?></li>
        <li>Montant final (avec 15 <?= DEVISE ?> de livraison) : <?= $totalTTC ?> <?= DEVISE ?></li>
    </ul>
</body>
</html>