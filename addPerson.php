<?php
// Insert a new person received from formAdd.php
// Connect to the database
$pdo = new PDO("mysql:host=localhost;port=3306;dbname=db_persons;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Read the POST values
$nom = $_POST['valNom'];
$prenom = $_POST['valPrenom'];
$points = $_POST['valPoints'];

// The id has no AUTO_INCREMENT in the table, so compute the next one
$id = $pdo->query("SELECT COALESCE(MAX(id), 0) + 1 FROM person")->fetchColumn();

// Prepared statement to avoid SQL injection
$stmt = $pdo->prepare("INSERT INTO person (id, nom, prenom, points) VALUES (?, ?, ?, ?)");
$stmt->execute([$id, $nom, $prenom, $points]);

// Redirect to the main page
header("Location: index.php");
exit;
