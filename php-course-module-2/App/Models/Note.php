<?php

namespace App\Models;

use Core\Database;

class Note
{
    public $id;
    public $note;
    public $title;
    public $created_at;
    public $updated_at;
    public $user_id;

    public static function all($search = null)
    {
        $db = new Database(config("database"));

        return $db->query(
            "select * from notes where user_id = :user_id" . (
                $search ? " and title like :search" : null
            ),
            self::class,
            array_merge(["user_id" => auth()->id], $search ? ["search" => "%$search%"] : [])
        )->fetchAll();
    }

    public function note()
    {
        if (session()->get("show")) {

            return secured_decrypt($this->note);
        }

        return "chave criptografada";
    }
}
