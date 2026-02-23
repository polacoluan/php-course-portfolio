<?php

namespace App\Controllers\Notes;

use Core\Validacao;

class DisplayController
{

    public function show()
    {
        $password = $_POST["password"];

        $validacao = Validacao::validate([
            "password" => ["required"]
        ], $_POST);

        if ($validacao->naoPassou()) {
            return view('notes/confirm');
        }

        if (!password_verify($password, auth()->password)) {
            flash()->push("validacoes", ["password" => ["Senha incorreta"]]);
            return view('notes/confirm');
        }

        session()->set("show", true);

        return redirect("/notes");
    }

    public function hide()
    {
        session()->forget("show");

        return redirect("/notes");
    }

    public function confirm()
    {
        return view("notes/confirm");
    }
}
