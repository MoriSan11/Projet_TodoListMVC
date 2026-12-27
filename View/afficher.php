<?php 
require_once __DIR__ . '/../config/escape.php'; 
require_once __DIR__ . '/../config/csrf.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>TodoList</h1>
    <table border="2">
        <thead>
            <tr>
                <th>TITLE</th>
                <th>ETAT</th>
                <th>DATE CREATION</th>
                <th>ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($taches as $t) { ?>
                <tr data-id="<?= e($t['id']) ?>">
                    <td><?= e($t['title']) ?></td>
                    <td><?= $t['done'] == 1 ? 'Done' : 'Not Done Yet' ?></td>
                    <td><?= e($t['created_at']) ?></td>
                    <td>
                        <form method="post" action="index.php">
                            <?php csrfField(); ?>
                            <input type="hidden" name="action" value="modifier">
                            <input type="hidden" name="id" value="<?= e($t['id']) ?>">
                            <button type="submit">Modifier</button>
                        </form>

                        <form method="post" action="index.php" onsubmit="return confirm('Voulez-vous vraiment supprimer cette tâche ?')">
                            <?php csrfField(); ?>
                            <input type="hidden" name="action" value="supprimer">
                            <input type="hidden" name="id" value="<?= e($t['id']) ?>">
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                    
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <form method="post" action="index.php">
        <?php csrfField(); ?>
        <input type="hidden" name="action" value="formulaireAjouter">
        <button type="submit">Ajouter Tache</button>
    </form>

</body>

</html>