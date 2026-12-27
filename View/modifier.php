<!DOCTYPE html>
<html lang="en">
<head>
    <?php require_once __DIR__ . '/../config/escape.php'; ?>
    <?php require_once __DIR__ . '/../config/csrf.php'; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>MODIFICATION DE LA TACHE : <?= e($tache['title']) ?></h1>
    <form method="post" action="index.php">
        <?php csrfField(); ?>
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?= e($tache['id']) ?>">
        <input type="text" name="title" value="<?= e($tache['title']) ?>"> <br><br>
        <input type="text" name="etat" value="<?= e($tache['done']) ?>"> <br><br>
        <button type="submit">Enregistrer</button>
    </form>
</body>
</html>