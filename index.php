<?php
ini_set('error_log', __DIR__.'/php_error.log');

require "models/DataBase.php";

if (!isset($_GET['c'])) {
    require_once "controllers/home.controller.php";
    $controller = new HomeController();
    call_user_func(array($controller,"Home"));
} else {
    $controller = $_GET["c"];
    if (!file_exists('controllers/'.$controller.'.controller.php')) {
        require "views/404notFound.php";
    } else {
        require_once "controllers/$controller.controller.php";
        $controller = ucwords($controller)."Controller";
        $controller = new $controller;
        $action = isset($_GET["a"]) ? $_GET["a"] : "Home";
        call_user_func(array($controller, $action));
    }
}

?>
