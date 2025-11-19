<?php
// ==== JSON OXU/SAXLA FUNKSIYASI ====
function getData()
{
    if (!file_exists("storage/db.txt")) file_put_contents("storage/db.txt", "[]");
    return json_decode(file_get_contents("storage/db.txt"), true);
}

function saveData($arr)
{
    file_put_contents("storage/db.txt", json_encode($arr, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

require_once 'controllers/addControllers.php';

require_once 'controllers/editControllers.php';

require_once 'controllers/deleteControllers.php';



require_once 'pages/edit.php';

require_once 'pages/add.php';

require_once 'pages/home.php';
