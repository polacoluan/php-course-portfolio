<?php

namespace App\Controllers\Notes;

use App\Models\Note;
use Core\Database;
use Core\Validacao;

class DeleteController
{
    public function delete()
    {
        $validacao = Validacao::validate([
            "id" => ["required"],
        ], $_POST);

        if ($validacao->naoPassou()) {
            return redirect("/notes?id=" . $_POST["id"]);
        }

        $database = new Database(config("database"));

        $database->query(
            "delete from  notes  where id = :id",
            Note::class,
            [
                "id" => $_POST["id"],
            ]
        );

        flash()->push("mensagem", "Nota removida com sucesso!");

        return redirect("/notes");
    }
}
