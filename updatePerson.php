<?php
// Update an existing person received from formUpdate.php
// Connect to the database
$pdo = new PDO("mysql:host=localhost;port=3306;dbname=db_persons;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Read the POST values
$id = $_POST['valId'];
$nom = $_POST['valNom'];
$prenom = $_POST['valPrenom'];
$points = $_POST['valPoints'];

// Prepared statement: update the row that has this id
$stmt = $pdo->prepare("UPDATE person SET nom = ?, prenom = ?, points = ? WHERE id = ?");
$stmt->execute([$nom, $prenom, $points, $id]);

// Redirect to the main page
header("Location: index.php");
exit;
