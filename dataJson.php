<?php
// "Console Tableau": show the table content as JSON
// Connect to the database
$pdo = new PDO("mysql:host=localhost;port=3306;dbname=db_persons;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Fetch all persons as associative arrays
$persons = $pdo->query("SELECT * FROM person ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);

// Encode them as readable JSON
$json = json_encode($persons, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data JSON</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <pre><?= htmlspecialchars($json) ?></pre>
        <!-- Back to the main page -->
        <a href="index.php" class="btn btn-cancel">Retour</a>
    </div>
</body>
</html>
