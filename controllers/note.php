<?php

$config = require("config.php");
$db = new Database($config['database']);

$headerContent = "Note";
$currentuserId = 3;


$note = $db->query("SELECT * FROM notes where id = :id", [
    'id' => $_GET['id'],
])->findOrFail();

authorize($note['user_id'] === $currentuserId);

require "views/note.view.php";