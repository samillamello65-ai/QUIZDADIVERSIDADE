<h1><?= e($title) ?></h1>

<form method="POST"
      action="<?= $alternativa
          ? url('admin/atualizar-alternativa/' . $alternativa['id_alternativa'])
          : url('admin/salvar-alternativa') ?>">

    <label>Texto da alternativa:</label>
    <textarea name="texto" required><?= e($alternativa['texto'] ?? '') ?></textarea>

    <br><br>

    <label>Letra:</label>
    <input type="text" name="letra"
           maxlength="1"
           value="<?= e($alternativa['letra'] ?? '') ?>">

    <br><br>

    <label>É a resposta correta?</label>
    <select name="correta">
        <option value="0" <?= (int) ($alternativa['correta'] ?? 0) === 0 ? 'selected' : '' ?>>
            Não
        </option>
        <option value="1" <?= (int) ($alternativa['correta'] ?? 0) === 1 ? 'selected' : '' ?>>
            Sim
        </option>
    </select>

    <br><br>

    <label>Pergunta:</label>
    <select name="id_pergunta" required>
        <option value="">Selecione uma pergunta</option>

        <?php foreach ($perguntas as $pergunta): ?>
            <option
                value="<?= e($pergunta['id_pergunta']) ?>"
                <?= (int) ($alternativa['id_pergunta'] ?? 0) === (int) $pergunta['id_pergunta'] ? 'selected' : '' ?>>
                <?= e($pergunta['enunciado']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <button type="submit">Salvar alternativa</button>
</form>

<p>
    <a href="<?= url('admin/alternativas') ?>">Voltar</a>
</p>