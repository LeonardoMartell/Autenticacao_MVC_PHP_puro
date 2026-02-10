<?php
require 'vendor/autoload.php';

use App\core\Router;
use App\core\Auth;

session_start();

$url = $_GET['url'] ?? '';

define('BASE_URL', __DIR__);

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

Auth::init();

$router = new Router;

require 'App/routes/web.php';

$router->dispatch($url);
