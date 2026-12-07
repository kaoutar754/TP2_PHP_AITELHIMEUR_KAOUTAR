<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 04 - Types et conversions</title>
</head>
<body>
    <h1>Exercice 04</h1>

    <?php
    // 1. Six variables de base
    $vInt = 42;
    $vStrNum = "42";
    $vFloat = 15.8;
    $vTrue = true;
    $vFalse = false;
    $vNull = null;
    ?>

    <h2>2. Types et valeurs initiales</h2>
    <pre>
<?php var_dump($vInt, $vStrNum, $vFloat, $vTrue, $vFalse, $vNull); ?>
    </pre>

    <h2>3. Conversions explicites (int et string)</h2>
    <pre>
<?php
$convIntFromStr = (int) $vStrNum;
$convIntFromFloat = (int) $vFloat;
$convStrFromInt = (string) $vInt;

var_dump($convIntFromStr, $convIntFromFloat, $convStrFromInt);
?>
    </pre>

    <h2>4. Affichage de true et false avec echo puis var_dump()</h2>
    <p>echo true : <?= true ?></p>
    <p>echo false : [<?= false ?>]</p>
    <pre>
<?php var_dump($vTrue, $vFalse); ?>
    </pre>

    <h2>5. Conversions en booleen</h2>
    <pre>
<?php
$boolFromZeroInt = (bool) 0;
$boolFromZeroStr = (bool) "0";
$boolFromPhpStr = (bool) "PHP";
$boolFromEmptyArr = (bool) [];

var_dump($boolFromZeroInt, $boolFromZeroStr, $boolFromPhpStr, $boolFromEmptyArr);
?>
    </pre>
</body>
</html>