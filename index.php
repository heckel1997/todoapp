<?php

require_once __DIR__ . '/includes/language.php';

$files = "tasks.json";

if (!file_exists($files)) {
    file_put_contents($files, json_encode([]));
}

$load = json_decode(file_get_contents($files), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newtask = trim($_POST["task"]);

    if ($newtask !== "") {
        $load[] = [
            "text" => $newtask,
            "done" => false
        ];

        file_put_contents($files, json_encode($load, JSON_PRETTY_PRINT));
    }

    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>To Do App</title>
    <link rel="stylesheet" href="styles/css/index/styles.css">
</head>
<body>
    <header>
<div class="lang-switch">
    <a href="?lang=de">DE</a>
    <a href="?lang=en">EN</a>
</div>
</header>

<div class="container">
<h1><?php echo t('app_title'); ?></h1>

    <form method="POST">
<input type="text" name="task" placeholder="<?php echo t('task_placeholder'); ?>">
        <button type="submit"><?php echo t('add_task'); ?></button>
    </form>

    <ul>
        <?php foreach ($load as $task): ?>
            <li class="<?php echo $task['done'] ? 'done' : ''; ?>">
                <span><?php echo htmlspecialchars($task['text']); ?></span>
            </li>
        <?php endforeach; ?>
    </ul>

    <p><a href="adm/index.php"><?php echo t('go_to_admin'); ?></a></p>
</div>

</body>
</html>