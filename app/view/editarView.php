<div id="modalEditar" class="modal" aria-hidden="true">
    <div class="modal-conteudo">
        <h2>Editar livro</h2>

        <form action="livraria.php?action=editar" method="POST">
            <input type="hidden" name="id" id="editarId">

            <label for="editarAutor">Nome do autor</label>
            <input type="text" name="nome_autor" id="editarAutor" maxlength="150" required>

            <label for="editarLivro">Nome do livro</label>
            <input type="text" name="nome_livro" id="editarLivro" maxlength="180" required>

            <label for="editarAno">Ano de publicação</label>
            <input type="number" name="ano_publicacao" id="editarAno" min="1" max="<?= (int) date('Y') ?>" required>

            <label for="editarNota">Nota</label>
            <select name="nota" id="editarNota" required>
                <option value="1">1 estrela</option>
                <option value="2">2 estrelas</option>
                <option value="3">3 estrelas</option>
                <option value="4">4 estrelas</option>
                <option value="5">5 estrelas</option>
            </select>

            <div class="acoes-formulario">
                <button type="submit">Salvar alterações</button>
                <button type="button" class="botao-secundario" onclick="fecharModal()">Cancelar</button>
            </div>
        </form>
    </div>
</div>
