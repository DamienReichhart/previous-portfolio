<?php

session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include '../vendor/autoload.php';

use App\Router;
use Dotenv\Dotenv;
use App\HttpRequest;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->safeLoad();

$httpRequest = new HttpRequest();

$router = new Router($httpRequest);
$router->route();



