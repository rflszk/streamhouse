<?php

require_once('Banco.php');

class Genero
{

    // atributos

    public $id;
    public $nome;

    // métodos

    public function cadastrar()
    {

        $sql = "INSERT INTO generos (nome)
                VALUES (?)";

        $banco = Banco::conectar();

        $comando = $banco->prepare($sql);

        $comando->execute([

            $this->nome

        ]);

        Banco::desconectar();

        return $comando->rowCount();

    }

    public function listar()
    {

        $sql = "SELECT * FROM generos";

        $banco = Banco::conectar();

        $comando = $banco->prepare($sql);

        $comando->execute();

        $arr_resultado = $comando->fetchAll(PDO::FETCH_ASSOC);

        Banco::desconectar();

        return $arr_resultado;

    }

    public function listarPorId()
    {

        $sql = "SELECT * FROM generos WHERE id = ?";

        $banco = Banco::conectar();

        $comando = $banco->prepare($sql);

        $comando->execute([

            $this->id

        ]);

        $arr_resultado = $comando->fetchAll(PDO::FETCH_ASSOC);

        Banco::desconectar();

        return $arr_resultado;

    }

    public function apagar()
    {

        $sql = "DELETE FROM generos WHERE id = ?";

        $banco = Banco::conectar();

        $comando = $banco->prepare($sql);

        $comando->execute([

            $this->id

        ]);

        Banco::desconectar();

        return $comando->rowCount();

    }

    public function atualizar()
    {

        $sql = "UPDATE generos
                SET nome = ?
                WHERE id = ?";

        $banco = Banco::conectar();

        $comando = $banco->prepare($sql);

        $comando->execute([

            $this->nome,
            $this->id

        ]);

        Banco::desconectar();

        return $comando->rowCount();

    }

}

?>