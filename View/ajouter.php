<!DOCTYPE html>
<html lang="en">
<head>
    <?php require_once __DIR__ . '/../config/csrf.php'; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>AJOUTER UNE NOUVELLE TACHE</h1>

    <form method="post" action="index.php">
         <?php csrfField(); ?>
         <input type="hidden" name="action" value="ajouter">
        Nom du Tache: <input type="text" name="title"> <br> <br>
        Etat: <input type="number" name="etat"> <br> <br>

        <button type="submit">Ajouter Tache</button>
    </form>
</body>
</html>