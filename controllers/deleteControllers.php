<?php
if (isset($_GET["delete"])) {
    $id = $_GET["delete"];
    $data = getData();
    $data = array_values(array_filter($data, fn($n) => $n["id"] != $id));
    saveData($data);
    header("Location: index.php");
    exit;
}