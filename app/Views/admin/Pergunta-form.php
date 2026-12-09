<h1><?= e($title) ?></h1>

<form method="POST"
      action="<?= $pergunta
          ? url('admin/atualizar-pergunta/' . $pergunta['id_pergunta'])
          : url('admin/salvar-pergunta') ?>">

    <label>Enunciado da pergunta:</label>
    <textarea name="enunciado" required><?= e($pergunta['enunciado'] ?? '') ?></textarea>

    <br><br>

    <label>Dificuldade:</label>
    <select name="dificuldade">
        <option value="">Selecione</option>

        <option value="Fácil"
            <?= ($pergunta['dificuldade'] ?? '') === 'Fácil' ? 'selected' : '' ?>>
            Fácil
        </option>

        <option value="Médio"
            <?= ($pergunta['dificuldade'] ?? '') === 'Médio' ? 'selected' : '' ?>>
            Médio
        </option>

        <option value="Difícil"
            <?= ($pergunta['dificuldade'] ?? '') === 'Difícil' ? 'selected' : '' ?>>
            Difícil
        </option>
    </select>

    <br><br>

    <label>Resposta correta:</label>
    <input type="text"
           name="resposta_correta"
           value="<?= e($pergunta['resposta_correta'] ?? '') ?>">

    <br><br>

    <label>Categoria:</label>
    <select name="id_categoria">

        <option value="">Sem categoria</option>

        <?php foreach ($categorias as $categoria): ?>
            <option
                value="<?= e($categoria['id_categoria']) ?>"
                <?= (string)($pergunta['id_categoria'] ?? '') === (string)$categoria['id_categoria'] ? 'selected' : '' ?>>
                <?= e($categoria['nome']) ?>
            </option>
        <?php endforeach; ?>

    </select>

    <br><br>

    <button type="submit">Salvar pergunta</button>

</form>

<p>
    <a href="<?= url('admin/perguntas') ?>">Voltar às perguntas</a>
</p>