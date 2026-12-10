<?php

require_once __DIR__ . '/../config/conexao.php';

class Usuario
{
    private mysqli $conexao;

    public function __construct()
    {
        $db = new Database();
        $this->conexao = $db->conectar();
    }

    public function buscarPorEmail(string $email): ?array
    {
        $sql = "SELECT id, nome, email, senha FROM usuarios WHERE email = ?";
        $stmt = $this->conexao->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $resultado = $stmt->get_result();
        $usuario = $resultado->fetch_assoc();
        $stmt->close();

        return $usuario ?: null;
    }
}
