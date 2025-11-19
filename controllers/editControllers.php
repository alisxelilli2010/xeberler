<?php
if (isset($_POST["edit"])) {
    $data = getData();
    foreach ($data as &$n) {
        if ($n["id"] == $_POST["id"]) {
            $n["title"] = $_POST["title"];
            $n["description"] = $_POST["description"];
        }
    }
    saveData($data);
    header("Location: index.php");
    exit;
}