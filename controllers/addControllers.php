<?php
if (isset($_POST["add"])) {
    $data = getData();
    $data[] = [
        "id" => count($data),
        "title" => $_POST["title"],
        "description" => $_POST["description"]
    ];
    saveData($data);
    header("Location: index.php");
    exit;
}