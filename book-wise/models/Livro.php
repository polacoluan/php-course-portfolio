<?php

class Livro
{
    public $id;
    public $titulo;
    public $autor;
    public $descricao;
    public $usuario_id;
    public $nota_avaliacao;
    public $count_avaliacoes;
    public $imagem;

    public function query($where = "", $params = [])
    {
        $database = new Database(config("database"));

        return $database
            ->query(
                "
            select 
                l.id, l.titulo, l.autor, l.descricao, l.imagem,
                ifnull(round(sum(a.nota) / 5.0),0) as nota_avaliacao,
                ifnull(count(a.id),0) as count_avaliacoes
            from 
                livros as l left join avaliacoes a on a.livro_id = l.id 
            where 
                $where
            group by
                l.id",
                Livro::class,
                $params
            );
    }

    public static function get($id)
    {
        return (new self)->query("l.id = :id", compact("id"))->fetch();
    }

    public static function getByUser($usuario_id)
    {
        return (new self)->query("l.usuario_id = :usuario_id", compact("usuario_id"))->fetchAll();
    }

    public static function all($pesquisa = "")
    {
        return (new self)->query("l.titulo like :pesquisa", ["pesquisa" => "%$pesquisa%"])->fetchAll();
    }
}
