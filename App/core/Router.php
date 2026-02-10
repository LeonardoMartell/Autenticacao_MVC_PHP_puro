<?php
namespace App\core;

use App\controllers\errors\ErrorController;
use App\core\Validator;
use App\models\User;

class Router
{
    private array $routes = [
        'GET' => [
            'static' => [],
            'dynamic' => []
        ],
        'POST' => [
            'static' => [],
            'dynamic' => []
        ]
    ];

    private function resolveController(string $controllerClass){
        return match ($controllerClass){
            'App\\controllers\\AuthController' =>
            new $controllerClass(
                new Validator,
                new User
            ),
            'App\\controllers\\UserController' =>
            new $controllerClass(
                new User,
                new Auth(new User)
            ),

            default => new $controllerClass()
        };
    }

    public function get($path, $controllerAction){
        $this->addRoute('GET', $path, $controllerAction);
    }

    public function post($path, $controllerAction){
        $this->addRoute('POST', $path, $controllerAction);
    }

    public function put($path, $controllerAction){
        $this->addRoute('PUT', $path, $controllerAction);
    }

    public function delete($path, $controllerAction){
        $this->addRoute('DELETE', $path, $controllerAction);
    }

    public function addRoute($method, $path, $controllerAction){
        $path = trim($path, '/');

        if(preg_match('/\{(\w+)\}/', $path)){
            $regex = preg_replace('/\{(\w+)\}/', '(?P<$1>[^/]+)', $path);
            $regex = "#^{$regex}$#";

            $this->routes[$method]['dynamic'][] = [
                'regex' => $regex,
                'action' => $controllerAction
            ];
        }else{
            $this->routes[$method]['static'][$path] = $controllerAction;
        }
    }

    private function callAction(String $controllerAction, Array $params = [])
    {
        [$controller, $action] = explode('@', $controllerAction);
        $controllerClass = "App\\controllers\\{$controller}";

        if(!class_exists($controllerClass)){
            (new ErrorController)->internalError();
            exit;
        }

        $instance = $this->resolveController($controllerClass);

        if(!method_exists($controllerClass, $action)){
            (new ErrorController)->internalError();
            exit;
        }

        return $instance->$action(...$params);
    }

    public function dispatch($url){
        $method = $_POST['_method'] ?? $_SERVER['REQUEST_METHOD'];
        $path = trim($url, '/');

        if(isset($this->routes[$method]['static'][$path])){
            return $this->callAction(
                $this->routes[$method]['static'][$path]
            );
        }

        foreach($this->routes[$method]['dynamic'] ?? [] as $route){
            if(preg_match($route['regex'], $path, $matches)){
                return $this->callAction(
                    $route['action'],
                    array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY)
                );
            }
        }

        (new ErrorController)->notFound();
    }
}