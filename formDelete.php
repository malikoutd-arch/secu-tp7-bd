<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete a person</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <!-- Form sent by POST to deletePerson.php -->
        <form action="deletePerson.php" method="POST">
            <p><label for="form_id">id:</label>
               <input type="number" name="valId" id="form_id" required></p>
            <button type="submit" class="btn btn-delete">Supprimer</button>
            <!-- Back to the main page without deleting -->
            <a href="index.php" class="btn btn-cancel">Annuler</a>
        </form>
    </div>
</body>
</html>
