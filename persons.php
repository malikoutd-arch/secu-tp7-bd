<?php
// Exo 12: display the content of the person table
// Connect to MySQL with PDO (host, port, database, user, empty password)
$pdo = new PDO("mysql:host=localhost;port=3306;dbname=db_persons;charset=utf8", "root", "");
// Throw exceptions on SQL errors
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// Run the query and fetch every row as an associative array
$rows = $pdo->query("SELECT * FROM person")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Persons</title>
</head>
<body>
    <h1>Result:</h1>
    <table border="1">
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['nom']) ?></td>
                <td><?= htmlspecialchars($row['prenom']) ?></td>
                <td><?= htmlspecialchars($row['points']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
