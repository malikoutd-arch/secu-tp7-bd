<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add a person</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <!-- Form sent by POST to addPerson.php -->
        <form action="addPerson.php" method="POST">
            <p><label for="form_nom">Nom:</label>
               <input type="text" name="valNom" id="form_nom" required></p>
            <p><label for="form_prenom">Prénom:</label>
               <input type="text" name="valPrenom" id="form_prenom" required></p>
            <p><label for="form_points">Points:</label>
               <input type="number" step="any" name="valPoints" id="form_points" required></p>
            <button type="submit" class="btn btn-add">Insérer</button>
            <!-- Back to the main page without saving -->
            <a href="index.php" class="btn btn-cancel">Annuler</a>
        </form>
    </div>
</body>
</html>
