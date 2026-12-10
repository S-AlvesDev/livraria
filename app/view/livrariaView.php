<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Livraria</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topo">
        <div>
            <h1>Livraria</h1>
            <p>Bem-vindo, <?= htmlspecialchars($_SESSION['nome'], ENT_QUOTES, 'UTF-8') ?>!</p>
        </div>
        <a class="link-sair" href="index.php?action=logout">Sair</a>
    </header>

    <main class="container">
        <section class="painel">
            <h2>Adicionar livro</h2>
            <form class="form-livro" action="livraria.php?action=criar" method="POST">
                <div>
                    <label for="nome_autor">Nome do autor</label>
                    <input type="text" id="nome_autor" name="nome_autor" maxlength="150" required>
                </div>
                <div>
                    <label for="nome_livro">Nome do livro</label>
                    <input type="text" id="nome_livro" name="nome_livro" maxlength="180" required>
                </div>
                <div>
                    <label for="ano_publicacao">Ano de publicação</label>
                    <input type="number" id="ano_publicacao" name="ano_publicacao" min="1" max="<?= (int) date('Y') ?>" required>
                </div>
                <div>
                    <label for="nota">Nota</label>
                    <select id="nota" name="nota" required>
                        <option value="">Selecione</option>
                        <option value="1">1 estrela</option>
                        <option value="2">2 estrelas</option>
                        <option value="3">3 estrelas</option>
                        <option value="4">4 estrelas</option>
                        <option value="5">5 estrelas</option>
                    </select>
                </div>
                <button type="submit">Adicionar livro</button>
            </form>
        </section>

        <section class="secao-livros">
            <h2>Livros cadastrados</h2>

            <?php if (!empty($livros)): ?>
                <div class="grade-livros">
                    <?php foreach ($livros as $livro): ?>
                        <article class="livro">
                            <h3><?= htmlspecialchars($livro['nome_livro'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p><strong>Autor:</strong> <?= htmlspecialchars($livro['nome_autor'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p><strong>Ano:</strong> <?= (int) $livro['ano_publicacao'] ?></p>
                            <p class="avaliacao" aria-label="Nota <?= (int) $livro['nota'] ?> de 5">
                                <?php for ($estrela = 1; $estrela <= 5; $estrela++): ?>
                                    <span class="<?= $estrela <= (int) $livro['nota'] ? 'estrela ativa' : 'estrela' ?>">★</span>
                                <?php endfor; ?>
                            </p>
                            <div class="acoes">
                                <button type="button" class="botao-editar"
                                    onclick='abrirModal(
                                        <?= (int) $livro["id"] ?>,
                                        <?= json_encode($livro["nome_autor"], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) ?>,
                                        <?= json_encode($livro["nome_livro"], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) ?>,
                                        <?= (int) $livro["ano_publicacao"] ?>,
                                        <?= (int) $livro["nota"] ?>
                                    )'>Editar</button>
                                <a class="botao-excluir" href="livraria.php?action=excluir&id=<?= (int) $livro['id'] ?>"
                                   onclick="return confirm('Deseja realmente excluir este livro?')">Excluir</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="vazio">Não há livros cadastrados ainda!</p>
            <?php endif; ?>
        </section>
    </main>

    <?php include __DIR__ . '/editarView.php'; ?>

    <script>
        function abrirModal(id, autor, livro, ano, nota) {
            document.getElementById('editarId').value = id;
            document.getElementById('editarAutor').value = autor;
            document.getElementById('editarLivro').value = livro;
            document.getElementById('editarAno').value = ano;
            document.getElementById('editarNota').value = nota;
            document.getElementById('modalEditar').style.display = 'block';
            document.getElementById('modalEditar').setAttribute('aria-hidden', 'false');
        }

        function fecharModal() {
            document.getElementById('modalEditar').style.display = 'none';
            document.getElementById('modalEditar').setAttribute('aria-hidden', 'true');
        }

        window.addEventListener('click', function(evento) {
            const modal = document.getElementById('modalEditar');
            if (evento.target === modal) fecharModal();
        });
    </script>
</body>
</html>
