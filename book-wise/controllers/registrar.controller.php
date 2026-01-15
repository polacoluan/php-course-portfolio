<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $validacao = Validacao::validate([
        "nome" => ["required"],
        "email" => ["required", "email", "confirmed", "unique:usuarios"],
        "senha" => ["required", "min:8", "max:30", "strong"]
    ], $_POST);

    if ($validacao->naoPassou("registrar")) {
        header("location: /book-wise/login");
        exit;
    }

    $database->query(
        "insert into usuarios (nome, email, senha) values (:nome, :email, :senha)",
        Usuario::class,
        [
            "nome" => $_POST["nome"],
            "email" => $_POST["email"],
            "senha" => password_hash($_POST["senha"], PASSWORD_DEFAULT),
        ]
    );
    flash()->push("mensagem", "Regitrado com sucesso!");
    header("location: /book-wise/login");
    exit;
}

header("location: /book-wise/login");
exit;
