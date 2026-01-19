<?php

$livro = Livro::get($_REQUEST["id"]);

$avaliacoes = $database->query("select * from avaliacoes where livro_id = :id", Avaliacao::class, ["id" => $_REQUEST["id"]])
    ->fetchAll();

view("livro", compact("livro", "avaliacoes"));
