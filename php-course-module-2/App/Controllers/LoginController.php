<?php

namespace App\Controllers;

use App\Models\User;
use Core\Database;
use Core\Validacao;

class LoginController
{
    public function index()
    {
        return view('login', template: "guest");
    }
    public function login()
    {
        $email = $_POST["email"];
        $password = $_POST["password"];

        $validacao = Validacao::validate([
            "email" => ["required", "email"],
            "password" => ["required"]
        ], $_POST);

        if ($validacao->naoPassou()) {
            return view('login', template: "guest");
        }

        $database = new Database(config("database"));

        $user = $database->query(
            "select * from users where email = :email",
            User::class,
            compact("email")
        )->fetch();


        if (!$user || !password_verify($password, $user->password)) {
            flash()->push("validacoes", ["email" => ["Usuário ou Senha não encontrados"]]);
            return view('login', template: "guest");
        }

        if ($user && password_verify($password, $user->password)) {
            $_SESSION["auth"] = $user;
            flash()->push("mensagem", "Seja bem vindo " . $user->name . "!");
            return redirect("/notes");
        }
    }
}
