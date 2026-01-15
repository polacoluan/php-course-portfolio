<?php

$pesquisar = $_REQUEST["pesquisar"] ?? '';

$livros = $database
    ->query("select 
                * 
            from 
                livros 
            where 
                titulo like :pesquisa 
                or autor like :pesquisa 
                or descricao like :pesquisa", Livro::class,   ["pesquisa" =>   "%$pesquisar%"])
    ->fetchAll();

view("index", compact("livros"));
