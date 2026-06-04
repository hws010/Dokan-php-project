<?php

require("functions.php");
require "Database.php";
//require "router.php";






$db = new Database();

echo "<ul>";
foreach($db->query("SELECT * FROM posts;") as $post){
    echo "<ul>" . $post['id'];
    echo "<li> {$post['title']} </li>";
    echo "</ul>";
}
echo "</ul>";