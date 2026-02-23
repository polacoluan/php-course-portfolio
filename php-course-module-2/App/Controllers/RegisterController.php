<?php

namespace App\Controllers;

use App\Models\User;
use Core\Database;
use Core\Validacao;

class RegisterController
{

    public function __invoke()
    {
        return view('register', template: "guest");
    }

    public function index()
    {
        return view('register', template: "guest");
    }

    public function register()
    {
        $validacao = Validacao::validate([
            "name" => ["required"],
            "email" => ["required", "email", "confirmed", "unique:users"],
            "password" => ["required", "min:8", "max:30", "strong"]
        ], $_POST);

        if ($validacao->naoPassou("registrar")) {
            return view("register", template: "guest");
        }

        $database = new Database(config("database"));

        $database->query(
            "insert into users (name, email, password) values (:name, :email, :password)",
            User::class,
            [
                "name" => $_POST["name"],
                "email" => $_POST["email"],
                "password" => password_hash($_POST["password"], PASSWORD_DEFAULT),
            ]
        );
        flash()->push("mensagem", "Regitrado com sucesso!");

        return view("login", template: "guest");
    }
}
