<h1><?= e($title) ?></h1>

<p>Gerenciamento das perguntas do Quiz Diversidade.</p>

<a href="<?= url('admin/criar-pergunta') ?>">
    + Nova pergunta
</a>

<hr>

<?php if (empty($perguntas)): ?>

    <p>Nenhuma pergunta cadastrada.</p>

<?php else: ?>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Enunciado</th>
                <th>Dificuldade</th>
                <th>Resposta correta</th>
                <th>Categoria</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($perguntas as $pergunta): ?>
                <tr>
                    <td><?= e($pergunta['id_pergunta']) ?></td>
                    <td><?= e($pergunta['enunciado']) ?></td>
                    <td><?= e($pergunta['dificuldade'] ?? '') ?></td>
                    <td><?= e($pergunta['resposta_correta'] ?? '') ?></td>
                    <td><?= e($pergunta['categoria_nome'] ?? '') ?></td>

                    <td>
                        <a href="<?= url('admin/editar-pergunta/' . $pergunta['id_pergunta']) ?>">
                            Editar
                        </a>

                        <form method="POST"
                              action="<?= url('admin/excluir-pergunta/' . $pergunta['id_pergunta']) ?>"
                              onsubmit="return confirm('Deseja excluir esta pergunta?')">

                            <button type="submit">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?php endif; ?>

<p>
    <a href="<?= url('admin/dashboard') ?>">Voltar ao painel</a>
</p>