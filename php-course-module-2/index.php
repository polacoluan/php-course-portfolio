<?php

require_once "./Core/functions.php";

spl_autoload_register(
    fn($class) =>  require base_path(str_replace("\\", DIRECTORY_SEPARATOR, $class) . ".php")
);

session_start();

require "routes.php";
