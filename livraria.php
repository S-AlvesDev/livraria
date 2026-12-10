<?php

session_start();

if (!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit;
}

require_once __DIR__ . '/app/controller/livroController.php';

$controller = new LivroController();
$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'criar':
        $controller->criar();
        break;
    case 'editar':
        $controller->editar();
        break;
    case 'excluir':
        $controller->excluir();
        break;
    default:
        $controller->index();
        break;
}
