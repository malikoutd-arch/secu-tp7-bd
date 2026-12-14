<?php
// Delete a person received from formDelete.php
// Connect to the database
$pdo = new PDO("mysql:host=localhost;port=3306;dbname=db_persons;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Read the POST value
$id = $_POST['valId'];

// Prepared statement: delete the row that has this id
$stmt = $pdo->prepare("DELETE FROM person WHERE id = ?");
$stmt->execute([$id]);

// Redirect to the main page
header("Location: index.php");
exit;
