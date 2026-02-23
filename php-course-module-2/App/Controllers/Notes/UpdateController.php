<?php

namespace App\Controllers\Notes;

use App\Models\Note;
use Core\Database;
use Core\Validacao;

class UpdateController
{
    public function update()
    {
        $validacao = Validacao::validate([
            "title" => ["required", "min:3", "max:255"],
            "note" => ["required"]
        ], $_POST);

        if ($validacao->naoPassou()) {
            return redirect("/notes?id=" . $_POST["id"]);
        }

        $database = new Database(config("database"));

        $database->query(
            "update notes set title = :title, note = :note, updated_at = :updated_at where id = :id",
            Note::class,
            [
                "title" => $_POST["title"],
                "note" => secured_encrypt($_POST["note"]),
                "id" => $_POST["id"],
                "updated_at" => date("Y-m-d H:i:s"),
            ]
        );

        flash()->push("mensagem", "Nota atualizada com sucesso!");

        return redirect("/notes?id=" . $_POST["id"]);
    }
}
