<!DOCTYPE html>
<html lang="en">
<head>
    <?php require_once __DIR__ . '/../config/csrf.php'; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une tâche</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <main class="form-card">
        <header class="form-card-header">
            <h1>Ajouter une tâche</h1>
        </header>
        <div class="form-card-body">
            <form method="post" action="index.php">
                <?php csrfField(); ?>
                <input type="hidden" name="action" value="ajouter">
                <div class="form-group">
                    <label for="title">Titre de la tâche</label>
                    <input type="text" id="title" name="title" required>
                </div>
                <div class="form-group">
                    <label for="etat">État (0 = à faire, 1 = terminée)</label>
                    <input type="number" id="etat" name="etat" min="0" max="1" value="0" required>
                </div>
                <div class="form-actions">
                    <button type="submit">Ajouter la tâche</button>
                    <a class="button secondary" href="index.php">Annuler</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>