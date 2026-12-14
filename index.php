<?php
// Main page: list persons with totals and action buttons
// Connect to the database
$pdo = new PDO("mysql:host=localhost;port=3306;dbname=db_persons;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Fetch all persons
$persons = $pdo->query("SELECT * FROM person ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);

// Number of rows and sum of points
$count = count($persons);
$total = array_sum(array_column($persons, 'points'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Persons</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card wide">
        <table>
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Points</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($persons as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars($p['id']) ?></td>
                        <td><?= htmlspecialchars($p['nom']) ?></td>
                        <td><?= htmlspecialchars($p['prenom']) ?></td>
                        <td><?= htmlspecialchars($p['points']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="summary">
            <span><?= $count ?> ligne(s)</span>
            <span>Total point(s)= <?= $total ?></span>
        </div>
        <div class="actions">
            <a href="dataJson.php" class="btn btn-console">Console Tableau</a>
            <a href="formDelete.php" class="btn btn-delete">Supprimer</a>
            <a href="formUpdate.php" class="btn btn-edit">Modifier</a>
            <a href="formAdd.php" class="btn btn-add">Ajouter</a>
        </div>
    </div>
</body>
</html>
