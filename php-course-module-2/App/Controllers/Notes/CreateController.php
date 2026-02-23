<?php

namespace App\Controllers\Notes;

use App\Models\Note;
use Core\Database;
use Core\Validacao;
use DateTime;

class CreateController
{
    public function index()
    {
        return view("notes/create");
    }
    public function store()
    {

        $validacao = Validacao::validate([
            "title" => ["required", "min:3", "max:255"],
            "note" => ["required"]
        ], $_POST);

        if ($validacao->naoPassou()) {
            return view("notes/create", $validacao);
        }

        $database = new Database(config("database"));

        $database->query(
            "insert into notes (title, note, user_id, created_at, updated_at) values (:title, :note, :user_id, :created_at, :updated_at)",
            Note::class,
            [
                "title" => $_POST["title"],
                "note" => secured_encrypt($_POST["note"]),
                "user_id" => auth()->id,
                "created_at" => date("Y-m-d H:i:s"),
                "updated_at" => date("Y-m-d H:i:s"),
            ]
        );
        flash()->push("mensagem", "Nota criada com sucesso!");

        redirect("/notes");
    }
}
