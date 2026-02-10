<?php

namespace App\core;
use App\core\Database;

class Model
{
    protected $db;

    public function __construct(){
        $this->db = Database::getInstance();
    }
}