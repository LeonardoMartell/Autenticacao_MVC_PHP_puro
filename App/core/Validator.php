<?php

namespace App\core;

class Validator
{
    public function __construct(){

    }

    public function validate(string $nome, string $email, string $senha):array
    {
        $errors = [];

        if($this->validateEmail($email) === False){
            $errors = 'Email inválido';
        }

        if(strlen($nome) < 4){
            $errors = 'O nome precisa conter pelo menos 4 letras'; 
        }

        if(strlen($senha) < 8){
            $errors = 'A senha precisa conter pelo menos 8 letras';
        }

        return $errors;
    }

    public function validateEmail($email):bool
    {
        if(filter_var($email, FILTER_VALIDATE_EMAIL)){
            return True;
        }else{
            return False;
        }
    }

    public function validatePass($senha, $hash):bool
    {
        if(password_verify($senha, $hash)){
            return True;
        }else{
            return False;
        }
    }
}