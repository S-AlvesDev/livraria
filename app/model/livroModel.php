<?php

require_once __DIR__ . '/../config/conexao.php';

class Livro
{
    private mysqli $conexao;

    public function __construct()
    {
        $db = new Database();
        $this->conexao = $db->conectar();
    }

    public function listar(int $usuario_id): array
    {
        $livros = [];
        $sql = "SELECT id, nome_autor, nome_livro, ano_publicacao, nota
                FROM livros
                WHERE usuario_id = ?
                ORDER BY nome_livro ASC";

        $stmt = $this->conexao->prepare($sql);
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        $resultado = $stmt->get_result();

        while ($row = $resultado->fetch_assoc()) {
            $livros[] = $row;
        }

        $stmt->close();
        return $livros;
    }

    public function criar(string $nome_autor, string $nome_livro, int $ano_publicacao, int $nota, int $usuario_id): bool
    {
        $sql = "INSERT INTO livros (nome_autor, nome_livro, ano_publicacao, nota, usuario_id)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conexao->prepare($sql);
        $stmt->bind_param("ssiii", $nome_autor, $nome_livro, $ano_publicacao, $nota, $usuario_id);
        $resultado = $stmt->execute();
        $stmt->close();

        return $resultado;
    }

    public function editar(string $nome_autor, string $nome_livro, int $ano_publicacao, int $nota, int $id, int $usuario_id): bool
    {
        $sql = "UPDATE livros
                SET nome_autor = ?, nome_livro = ?, ano_publicacao = ?, nota = ?
                WHERE id = ? AND usuario_id = ?";

        $stmt = $this->conexao->prepare($sql);
        $stmt->bind_param("ssiiii", $nome_autor, $nome_livro, $ano_publicacao, $nota, $id, $usuario_id);
        $resultado = $stmt->execute();
        $stmt->close();

        return $resultado;
    }

    public function excluir(int $id, int $usuario_id): bool
    {
        $sql = "DELETE FROM livros WHERE id = ? AND usuario_id = ?";
        $stmt = $this->conexao->prepare($sql);
        $stmt->bind_param("ii", $id, $usuario_id);
        $resultado = $stmt->execute();
        $stmt->close();

        return $resultado;
    }
}
