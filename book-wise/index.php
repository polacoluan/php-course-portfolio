<?php

require "./models/Validacao.php";
require "./models/Livro.php";
require "./models/Usuario.php";
require "./models/Flash.php";
require "./models/Avaliacao.php";

session_start();

require "functions.php";

require "./models/Database.php";

require "routes.php";
