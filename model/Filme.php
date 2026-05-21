<?php

require_once('Banco.php');

class Filme
{

    // atributos

    public $id;
    public $titulo;
    public $ano_lancamento;
    public $diretor;
    public $duracao;
    public $classificacao;
    public $genero_id;
    public $sinopse;

    // métodos

    public function cadastrar()
    {

        $sql = "INSERT INTO filmes
                (titulo, ano_lancamento, diretor, duracao, classificacao, genero_id, sinopse)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $banco = Banco::conectar();

        $comando = $banco->prepare($sql);

        $comando->execute([

            $this->titulo,
            $this->ano_lancamento,
            $this->diretor,
            $this->duracao,
            $this->classificacao,
            $this->genero_id,
            $this->sinopse

        ]);

        Banco::desconectar();

        return $comando->rowCount();

    }

    public function listar()
    {

        $sql = "SELECT filmes.*,
                       generos.nome AS genero
                FROM filmes
                LEFT JOIN generos
                ON filmes.genero_id = generos.id";

        $banco = Banco::conectar();

        $comando = $banco->prepare($sql);

        $comando->execute();

        $arr_resultado = $comando->fetchAll(PDO::FETCH_ASSOC);

        Banco::desconectar();

        return $arr_resultado;

    }

    public function listarPorId()
    {

        $sql = "SELECT * FROM filmes WHERE id = ?";

        $banco = Banco::conectar();

        $comando = $banco->prepare($sql);

        $comando->execute([$this->id]);

        $arr_resultado = $comando->fetchAll(PDO::FETCH_ASSOC);

        Banco::desconectar();

        return $arr_resultado;

    }

    public function apagar()
    {

        $sql = "DELETE FROM filmes WHERE id = ?";

        $banco = Banco::conectar();

        $comando = $banco->prepare($sql);

        $comando->execute([$this->id]);

        Banco::desconectar();

        return $comando->rowCount();

    }

    public function atualizar()
    {

        $sql = "UPDATE filmes
                SET titulo = ?,
                    ano_lancamento = ?,
                    diretor = ?,
                    duracao = ?,
                    classificacao = ?,
                    genero_id = ?,
                    sinopse = ?
                WHERE id = ?";

        $banco = Banco::conectar();

        $comando = $banco->prepare($sql);

        $comando->execute([

            $this->titulo,
            $this->ano_lancamento,
            $this->diretor,
            $this->duracao,
            $this->classificacao,
            $this->genero_id,
            $this->sinopse,
            $this->id

        ]);

        Banco::desconectar();

        return $comando->rowCount();

    }

}

?>