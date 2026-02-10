<?php
namespace App\core;

abstract class Controller
{
    protected function template($view, $viewData = [])
    {
        extract($viewData);
        require_once(__DIR__.'/../views/partials/template.php');
    }

    protected function userTemplate($view, $viewData = []){
        extract($viewData);
        require_once(__DIR__.'/../views/partials/templateHeader.php');
    }
    
    protected function view($view, $viewData = []){
        extract($viewData);
        $viewFile = __DIR__.'/../views/'.$view.'.php';
        if(file_exists($viewFile)){
            require_once($viewFile);
        }else{
            throw new \Exception('Arquivo inexistente');
        }
    }

    protected function validateCsrf():void
    {
        if($_SERVER['REQUEST_METHOD'] === 'GET'){
            return;
        }

        $token = $_POST['_csrf'] ?? null;

        if(!Csrf::validate($token)){
            http_response_code(403);
            die('CSRF token inválido!');
        }
    }

    protected function redirect($page){
        header("Location: http://localhost/jwt/$page");
        exit;
    }

    protected function redirectWithMessage($session, $content, $page){
        $_SESSION[$session] = $content;
        header("Location: http://localhost/jwt/$page");
        exit;
    }
}