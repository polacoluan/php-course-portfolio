<?php

if (!auth()) {
    abort(403);
}

$livros = Livro::getByUser(auth()->id);

view("meus-livros", compact("livros"));
