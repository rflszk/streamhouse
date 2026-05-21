<?php

require_once('Banco.php');

class Usuario
{

    // atributos

    public $id;
    public $nome;
    public $email;
    public $senha;
    public $data_cadastro;
    public $tipo;

    // métodos

    public function cadastrar()
    {

        $sql = "INSERT INTO usuarios
            (nome, email, senha, tipo)
            VALUES (?, ?, ?, ?)";

        $banco = Banco::conectar();

        $comando = $banco->prepare($sql);

        $comando->execute([

            $this->nome,
            $this->email,
            hash('sha256', $this->senha),
            $this->tipo

        ]);

        Banco::desconectar();

        return $comando->rowCount();
    }

    public function logar()
    {

        $sql = "SELECT * FROM usuarios
            WHERE email = ?
            AND senha = ?";

        $banco = Banco::conectar();

        $comando = $banco->prepare($sql);

        $comando->execute([

            $this->email,
            hash('sha256', $this->senha)

        ]);

        $arr_resultado = $comando->fetchAll(PDO::FETCH_ASSOC);

        Banco::desconectar();

        return $arr_resultado;
    }
    public function listar()
    {

        $sql = "SELECT * FROM usuarios";

        $banco = Banco::conectar();

        $comando = $banco->prepare($sql);

        $comando->execute();

        $arr_resultado = $comando->fetchAll(PDO::FETCH_ASSOC);

        Banco::desconectar();

        return $arr_resultado;
    }

    public function listarPorId()
    {

        $sql = "SELECT * FROM usuarios WHERE id = ?";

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

        $sql = "DELETE FROM usuarios WHERE id = ?";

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

        $sql = "UPDATE usuarios
                SET nome = ?,
                    email = ?,
                    senha = ?,
                    tipo = ?
                WHERE id = ?";

        $banco = Banco::conectar();

        $comando = $banco->prepare($sql);

        $comando->execute([

            $this->nome,
            $this->email,
            $this->senha,
            $this->tipo,
            $this->id

        ]);

        Banco::desconectar();

        return $comando->rowCount();
    }
}
