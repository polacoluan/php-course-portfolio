<?php

$uri = str_replace(["/", "book-wise"], "", parse_url($_SERVER["REQUEST_URI"])["path"]);

$controller =  empty($uri) ? "index" : $uri;

if (!file_exists(__DIR__ . "/controllers/{$controller}.controller.php")) {
    abort();
}

require_once(__DIR__ . "/controllers/{$controller}.controller.php");
