<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $senha = $_POST["senha"];

    $validacao = Validacao::validate([
        "email" => ["required", "email"],
        "senha" => ["required"]
    ], $_POST);

    if ($validacao->naoPassou("login")) {
        header("location: /book-wise/login");
        exit;
    }

    $usuario = $database->query(
        "select * from usuarios where email = :email",
        Usuario::class,
        compact("email")
    )->fetch();

    if ($usuario) {

        if (!password_verify($senha, $usuario->senha)) {
            flash()->push("validacoes_login", ["Usuário ou senha não encontrados"]);
            header("location: /book-wise/login");
            exit;
        }

        $_SESSION["auth"] = $usuario;
        flash()->push("mensagem", "Seja bem vindo " . $usuario->nome . "!");
        header("location: /book-wise/");
        exit;
    }
}

view("login");
