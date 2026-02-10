<?php

namespace App\core;
use PDO;
use PDOException;

class Database
{
    private $connection;

    private static $instance;

    private function __construct(){
        $this->connect();
    }

    public static function getInstance(){
        if(self::$instance === null){
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function connect(){
        $dsn = 'mysql:host='.$_ENV['host'].';dbname='.$_ENV['dbName'].';charset='.$_ENV['charset'];

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ];

        try{
            $this->connection = new PDO($dsn, $_ENV['user'], $_ENV['pass'], $options);
        }catch(PDOException $e){
            echo 'Erro de conexão: '.$e->getMessage();
        }
    }

    public function fetch($sql, $params = []):array
    {
        $stmt = $this->query($sql, $params);
        if($stmt->rowCount() > 0){
            return $stmt->fetch();
        }else{
            return [];
        }
    }

    public function fetchAll($sql, $params = []):array
    {
        $stmt = $this->query($sql, $params);
        if($stmt->rowCount() > 0){
            return $stmt->fetchAll();
        }else{
            return [];
        }
    }

    public function execute($sql, $params = []){
        $stmt = $this->query($sql, $params);
        return $stmt->rowCount();
    }

    public function query($sql, $params = []){
        try{
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        }catch(PDOException $e){
            echo 'Erro: '.$e->getMessage();
        }
    }
}