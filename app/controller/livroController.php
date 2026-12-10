<?php

require_once __DIR__ . '/../model/livroModel.php';

class LivroController
{
    private Livro $livroModel;

    public function __construct()
    {
        $this->livroModel = new Livro();
    }

    public function index(): void
    {
        $usuario_id = (int) $_SESSION['id'];
        $livros = $this->livroModel->listar($usuario_id);
        include __DIR__ . '/../view/livrariaView.php';
    }

    public function criar(): void
    {
        $dados = $this->validarDados();

        if ($dados !== null) {
            [$nome_autor, $nome_livro, $ano_publicacao, $nota] = $dados;
            $this->livroModel->criar($nome_autor, $nome_livro, $ano_publicacao, $nota, (int) $_SESSION['id']);
        }

        header("Location: livraria.php");
        exit;
    }

    public function editar(): void
    {
        $dados = $this->validarDados();

        if ($dados !== null && isset($_POST['id'])) {
            [$nome_autor, $nome_livro, $ano_publicacao, $nota] = $dados;
            $id = filter_var($_POST['id'], FILTER_VALIDATE_INT);

            if ($id && $id > 0) {
                $this->livroModel->editar($nome_autor, $nome_livro, $ano_publicacao, $nota, $id, (int) $_SESSION['id']);
            }
        }

        header("Location: livraria.php");
        exit;
    }

    public function excluir(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id && $id > 0) {
            $this->livroModel->excluir($id, (int) $_SESSION['id']);
        }

        header("Location: livraria.php");
        exit;
    }

    private function validarDados(): ?array
    {
        $nome_autor = trim($_POST['nome_autor'] ?? '');
        $nome_livro = trim($_POST['nome_livro'] ?? '');
        $ano_publicacao = filter_var($_POST['ano_publicacao'] ?? null, FILTER_VALIDATE_INT);
        $nota = filter_var($_POST['nota'] ?? null, FILTER_VALIDATE_INT);
        $ano_atual = (int) date('Y');

        if (
            $nome_autor === '' ||
            $nome_livro === '' ||
            !$ano_publicacao ||
            $ano_publicacao < 1 ||
            $ano_publicacao > $ano_atual ||
            $nota === false ||
            $nota < 1 ||
            $nota > 5
        ) {
            return null;
        }

        return [$nome_autor, $nome_livro, $ano_publicacao, $nota];
    }
}
