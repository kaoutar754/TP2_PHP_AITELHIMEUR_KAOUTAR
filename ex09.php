<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 09 - Tableau associatif et foreach</title>
</head>
<body>
    <h1>Exercice 09</h1>

    <?php
    $notes = [
        "Amine" => 12,
        "Sara" => 16,
        "Youssef" => 8,
        "Lina" => 14,
        "Adam" => 10
    ];

    $somme = 0;
    $nbValides = 0;
    $meilleureNote = null;
    $meilleurEtudiant = "";
    ?>

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Etudiant</th>
                <th>Note</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($notes as $etudiant => $note): ?>
                <?php
                $somme += $note;

                if ($note >= 10) {
                    $statut = "Valide";
                    $nbValides++;
                } else {
                    $statut = "Non valide";
                }

                if ($meilleureNote === null || $note > $meilleureNote) {
                    $meilleureNote = $note;
                    $meilleurEtudiant = $etudiant;
                }
                ?>
                <tr>
                    <td><?= htmlspecialchars($etudiant) ?></td>
                    <td><?= $note ?></td>
                    <td><?= $statut ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php
    $moyenne = count($notes) > 0 ? $somme / count($notes) : 0;
    ?>

    <h2>Resume</h2>
    <ul>
        <li>Somme des notes : <?= $somme ?></li>
        <li>Moyenne de la classe : <?= $moyenne ?></li>
        <li>Nombre d'etudiants ayant valide : <?= $nbValides ?></li>
        <li>Meilleure note : <?= htmlspecialchars($meilleurEtudiant) ?> (<?= $meilleureNote ?>)</li>
    </ul>
</body>
</html>