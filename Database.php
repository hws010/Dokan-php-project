<?php

class Database{

    private $connection;
    public function __construct($host = "localhost", $port = "3306", $dbname = "myapp", $username = "root", $password = "") {
        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4;";
        $this->connection = new PDO($dsn, $username, $password);
    }

    public function query($query) {
        $statment = $this->connection->prepare($query);
        $statment->execute();
        $posts = $statment->fetchAll(PDO::FETCH_ASSOC);
        return $posts;
    }

}