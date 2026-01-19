<?php

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("location: /book-wise");
    exit;
}

if (!auth()) {
    abort(403);
}

$usuario_id = auth()->id;
$titulo = $_POST["titulo"];
$descricao = $_POST["descricao"];
$autor = $_POST["autor"];

$validacao = Validacao::validate([
    "titulo" => ["required"],
    "autor" => ["required"],
    "descricao" => ["required"]
], $_POST);

if ($validacao->naoPassou()) {
    header("location: /book-wise/meus-livros");
    exit;
}

$dir =  __DIR__ . "/../images/";
$file = $dir . basename($_FILES["imagem"]["name"]);
$novoNome = md5(rand());
$extensao = pathinfo($file, PATHINFO_EXTENSION);
$imagem = "$dir$novoNome.$extensao";

move_uploaded_file($_FILES["imagem"]["tmp_name"], $imagem);

$database->query(
    "insert into livros (usuario_id, titulo, autor, descricao, imagem) values (:usuario_id, :titulo, :autor, :descricao, :imagem)",
    Avaliacao::class,
    compact("usuario_id", "titulo", "autor", "descricao", "imagem")
);

flash()->push("mensagem", "Livro criado com sucesso");
header("location: /book-wise/meus-livros");
exit;
