<?php

class Database
{
    private string $servidor = 'localhost';
    private string $usuario = 'root';
    private string $senha = '';
    private string $banco = 'livraria';

    public mysqli $conexao;

    public function conectar(): mysqli
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $this->conexao = new mysqli(
                $this->servidor,
                $this->usuario,
                $this->senha,
                $this->banco
            );
            $this->conexao->set_charset('utf8mb4');
            return $this->conexao;
        } catch (mysqli_sql_exception $e) {
            die('Erro ao conectar ao banco de dados. Verifique a configuração e importe o arquivo database.sql.');
        }
    }
}
