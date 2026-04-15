<?php

$files = "../tasks.json";

if (!file_exists($files)) {
    file_put_contents($files, json_encode([]));
}

$load = json_decode(file_get_contents($files), true);

if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];

    if (isset($load[$id])) {
        unset($load[$id]);
        $load = array_values($load);
        file_put_contents($files, json_encode($load));
    }
}

header("Location: index.php");
exit();