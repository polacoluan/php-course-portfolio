<?php

namespace Core;

class Validacao
{
    public $validacoes = [];

    public static function validate($regras, $dados)
    {
        $validacao = new self;

        foreach ($regras as $campo => $regrasDoCampo) {
            foreach ($regrasDoCampo as $regra) {
                $valorDoCampo = $dados[$campo];
                if ($regra == "confirmed") {
                    $validacao->$regra($campo, $valorDoCampo, $dados["{$campo}_confirmation"]);
                } else if (str_contains($regra, ":")) {
                    $temp = explode(":", $regra);
                    $regra = $temp[0];
                    $regraAr = $temp[1];

                    $validacao->$regra($regraAr, $campo, $valorDoCampo);
                } else {
                    $validacao->$regra($campo, $valorDoCampo);
                }
            }
        }

        return $validacao;
    }

    private function required($campo, $valor)
    {
        if (strlen($valor) == 0) {
            $this->addError($campo, "O $campo é obrigatório");
        }
    }

    private function email($campo, $valor)
    {
        if (!filter_var($valor, FILTER_VALIDATE_EMAIL)) {
            $this->addError($campo, "O $campo é inválido");
        }
    }

    private function confirmed($campo, $valor, $valorDeconfirmation)
    {
        if ($valor != $valorDeconfirmation) {
            $this->addError($campo, "O $campo de confirmação está diferente");
        }
    }

    private function min($min, $campo,  $valor)
    {
        if (strlen($valor) <= $min) {
            $this->addError($campo, "$campo precisa ser maior que $min");
        }
    }

    private function max($max, $campo,  $valor)
    {
        if (strlen($valor) > $max) {
            $this->addError($campo, "$campo precisa ser menor que $max");
        }
    }

    private function strong($campo, $valor)
    {
        if (!strpbrk($valor, "!@$%¨&|()*")) {
            $this->addError($campo, "$campo precisa ter um *");
        }
    }

    private function unique($tabela, $campo, $valor)
    {
        if (strlen($valor) == 0) {
            return;
        }

        $database = new Database(config("database"));


        $resultado = $database->query(query: "select * from $tabela where $campo = :valor", params: compact("valor"))->fetch();

        if ($resultado) {
            $this->addError($campo, "O $campo já está sendo usado");
        }
    }


    public function naoPassou($nomeCustomizado = null)
    {
        $chave = "validacoes";

        if ($nomeCustomizado) {
            $chave .= "_$nomeCustomizado";
        }

        flash()->push($chave, $this->validacoes);
        return sizeof($this->validacoes) > 0;
    }

    private function addError($campo, $erro)
    {
        $this->validacoes[$campo][] = $erro;
    }
}
