<?php
namespace App\controllers\errors;

class ErrorController{
    public function internalError(){
        echo 'Caraio, deu erro';
    }

    public function notFound(){
        echo 'Existe não pcr';
    }
}