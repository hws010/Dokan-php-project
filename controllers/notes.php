<?php

$config = require("config.php");
$db = new Database($config['database']);


$headerContent = "My Notes";

$notes = $db->query("SELECT * FROM notes where user_id = 3")->findAll();



require "views/notes.view.php";