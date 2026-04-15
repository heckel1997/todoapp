<?php
require_once __DIR__ . '/../includes/language.php';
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
    <link rel="stylesheet" href="../styles/css/adm/styles.css">
</head>
<body>

<div class="container">
<h1 class="admin-title"><?php echo t('admin_title'); ?></h1>

    <div class="admin-nav">
<a href="../index.php"><?php echo t('back_to_app'); ?></a>
    </div>

    <ul class="admin-list">
        <?php foreach ($load as $index => $task): ?>
            <li class="<?php echo $task['done'] ? 'done' : ''; ?>">
                <span><?php echo htmlspecialchars($task['text']); ?></span>

                <div class="admin-actions">
<a href="toggle.php?id=<?php echo $index; ?>" class="btn-toggle">
    <?php echo $task['done'] ? t('mark_open') : t('mark_done'); ?>
</a>

<a href="delete.php?id=<?php echo $index; ?>" class="btn-delete">
    <?php echo t('delete'); ?>
</a>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

</body>
</html>