<?php
$files = "../tasks.json";

if (!file_exists($files)) {
    file_put_contents($files, json_encode([]));
}

$load = json_decode(file_get_contents($files), true);
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<div class="container">
    <h1 class="admin-title">Admin Panel</h1>

    <div class="admin-nav">
        <a href="../index.php">← Zurück zur App</a>
    </div>

    <ul class="admin-list">
        <?php foreach ($load as $index => $task): ?>
            <li class="<?php echo $task['done'] ? 'done' : ''; ?>">
                <span><?php echo htmlspecialchars($task['text']); ?></span>

                <div class="admin-actions">
                    <a class="btn-toggle" href="toggle.php?id=<?php echo $index; ?>">
                        <?php echo $task['done'] ? 'Offen machen' : 'Erledigen'; ?>
                    </a>

                    <a class="btn-delete" href="delete.php?id=<?php echo $index; ?>">
                        Löschen
                    </a>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

</body>
</html>