<?php

require_once __DIR__ . '/../model/loginModel.php';

class UsuarioController
{
    private Usuario $usuarioModel;

    public function __construct()
    {
        $this->usuarioModel = new Usuario();
    }

    public function login(): void
    {
        if (isset($_SESSION['id'])) {
            header("Location: livraria.php");
            exit;
        }

        include __DIR__ . '/../view/loginView.php';
    }

    public function autenticar(): void
    {
        if (!isset($_POST['email'], $_POST['senha'])) {
            header("Location: index.php");
            exit;
        }

        $email = trim($_POST['email']);
        $senha = $_POST['senha'];

        if ($email === '' || $senha === '') {
            $erro = "Preencha seu e-mail e senha.";
            include __DIR__ . '/../view/loginView.php';
            return;
        }

        $usuario = $this->usuarioModel->buscarPorEmail($email);

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            session_regenerate_id(true);
            $_SESSION['id'] = (int) $usuario['id'];
            $_SESSION['nome'] = $usuario['nome'];

            header("Location: livraria.php");
            exit;
        }

        $erro = "E-mail ou senha estão incorretos.";
        include __DIR__ . '/../view/loginView.php';
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
        }

        session_destroy();
        header("Location: index.php");
        exit;
    }
}
