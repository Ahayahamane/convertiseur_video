<?php


use Dotenv\Dotenv;
    require __DIR__ . '/vendor/autoload.php';
    $dotenv = Dotenv::createImmutable(__DIR__);
    $dotenv->load();

use app\core\Router;
use app\core\Session;

define("ROOT", __DIR__);
define("VIEW",__DIR__."/app/views");
define("MEDIAS",__DIR__."/public/medias");

new Session();

$router = new Router();