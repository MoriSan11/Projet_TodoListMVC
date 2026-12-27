<?php 
require_once __DIR__ . '/../config/escape.php'; 
require_once __DIR__ . '/../config/csrf.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TodoList</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <main class="app-shell">
        <section class="app-card">
            <header class="app-header">
                <div>
                    <h1>TodoList</h1>
                    <p class="subtitle">Organisez vos tâches simplement.</p>
                </div>
                <form method="post" action="index.php">
                    <?php csrfField(); ?>
                    <input type="hidden" name="action" value="formulaireAjouter">
                    <button type="submit">Ajouter une tâche</button>
                </form>
            </header>

            <div class="table-wrap">
                <?php if (empty($taches)) { ?>
                    <div class="empty-state">Aucune tâche pour le moment.</div>
                <?php } else { ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Titre</th>
                                <th>État</th>
                                <th>Date de création</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($taches as $t) { ?>
                                <tr data-id="<?= e($t['id']) ?>">
                                    <td class="task-title"><?= e($t['title']) ?></td>
                                    <td>
                                        <span class="status <?= $t['done'] == 1 ? 'done' : '' ?>">
                                            <?= $t['done'] == 1 ? 'Terminée' : 'À faire' ?>
                                        </span>
                                    </td>
                                    <td><?= e($t['created_at']) ?></td>
                                    <td>
                                        <div class="actions">
                                            <form method="post" action="index.php">
                                                <?php csrfField(); ?>
                                                <input type="hidden" name="action" value="modifier">
                                                <input type="hidden" name="id" value="<?= e($t['id']) ?>">
                                                <button type="submit" class="secondary">Modifier</button>
                                            </form>
                                            <form method="post" action="index.php" onsubmit="return confirm('Voulez-vous vraiment supprimer cette tâche ?')">
                                                <?php csrfField(); ?>
                                                <input type="hidden" name="action" value="supprimer">
                                                <input type="hidden" name="id" value="<?= e($t['id']) ?>">
                                                <button type="submit" class="danger">Supprimer</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                <?php } ?>
            </div>
        </section>
    </main>
</body>

</html>