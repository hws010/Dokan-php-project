<?php

use LDAP\Result;

class Database{

    private $connection;
    private $statment;

    public function __construct($config, $username = "phpuser", $password = "password") {

        $dsn = "mysql:" . http_build_query($config, "", ';');

        $this->connection = new PDO($dsn, $username, $password, [
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    public function query($query, $params = []) {
        $this->statment = $this->connection->prepare($query);

        $this->statment->execute($params);

        return $this;
    }

    public function find(){
        return $this->statment->fetch();
    }

    public function findOrFail(){
        $result = $this->find();
        if(!$result) abort();
        return $result;
    }

    public function findAll(){
        return $this->statment->fetchAll();
    }

}