<?php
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
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container">
    <h1>To Do Liste</h1>

    <form method="POST">
        <input type="text" name="task" placeholder="Neue Aufgabe hinzufügen">
        <button type="submit">Hinzufügen</button>
    </form>

    <ul>
        <?php foreach ($load as $task): ?>
            <li class="<?php echo $task['done'] ? 'done' : ''; ?>">
                <span><?php echo htmlspecialchars($task['text']); ?></span>
            </li>
        <?php endforeach; ?>
    </ul>

    <p><a href="adm/index.php">Zum Admin Panel</a></p>
</div>

</body>
</html>