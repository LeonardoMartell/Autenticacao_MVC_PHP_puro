<?php
use App\core\Router;

$router = new Router;

$router->get('/', 'HomeController@index');

$router->get('/user/home', 'UserController@home');

$router->get('/user/login', 'UserController@login');
$router->post('/user/login', 'AuthController@login');

$router->get('/user/criar', 'UserController@criar');
$router->post('/user/criar', 'AuthController@create');

$router->get('/user/users', 'UserController@users');

$router->get('/user/editar/{id}', 'UserController@edit');
$router->put('/user/editar/{id}', 'AuthController@edit');

$router->post('/user/logout', 'AuthController@logout');
$router->delete('/user/delete/{id}', 'AuthController@delete');