<h1><?= e($title) ?></h1>

<form method="POST"
      action="<?= $categoria
          ? url('admin/atualizar-categoria/' . $categoria['id_categoria'])
          : url('admin/salvar-categoria') ?>">

    <label>Nome da categoria:</label>
    <input type="text" name="nome"
           value="<?= e($categoria['nome'] ?? '') ?>"
           required>

    <br><br>

    <label>Descrição:</label>
    <textarea name="descricao"><?= e($categoria['descricao'] ?? '') ?></textarea>

    <br><br>

    <label>Tema:</label>
    <input type="text" name="tema"
           value="<?= e($categoria['tema'] ?? '') ?>">

    <br><br>

    <label>Nível:</label>
    <input type="text" name="nivel"
           value="<?= e($categoria['nivel'] ?? '') ?>">

    <br><br>

    <button type="submit">Salvar categoria</button>
</form>

<p>
    <a href="<?= url('admin/categorias') ?>">Voltar às categorias</a>
</p>