<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Livraria</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="pagina-login">
    <main class="painel-login">
        <h1>Livraria</h1>
        <p class="subtitulo">Acesse sua conta para continuar.</p>

        <?php if (isset($erro)): ?>
            <p class="mensagem-erro"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form action="index.php?action=autenticar" method="POST">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" required>

            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" required>

            <button type="submit">Entrar</button>
        </form>
    </main>
</body>
</html>
