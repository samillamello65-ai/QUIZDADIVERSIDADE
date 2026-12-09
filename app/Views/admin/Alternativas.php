<h1><?= e($title) ?></h1>

<p>Gerenciamento das alternativas do Quiz Diversidade.</p>

<a href="<?= url('admin/criar-alternativa') ?>">
    + Nova alternativa
</a>

<hr>

<?php if (empty($alternativas)): ?>

    <p>Nenhuma alternativa cadastrada.</p>

<?php else: ?>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Letra</th>
                <th>Texto</th>
                <th>Correta?</th>
                <th>Pergunta</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($alternativas as $alternativa): ?>
                <tr>
                    <td><?= e($alternativa['id_alternativa']) ?></td>
                    <td><?= e($alternativa['letra'] ?? '') ?></td>
                    <td><?= e($alternativa['texto']) ?></td>
                    <td><?= (int) $alternativa['correta'] === 1 ? 'Sim' : 'Não' ?></td>
                    <td><?= e($alternativa['pergunta_enunciado']) ?></td>

                    <td>
                        <a href="<?= url('admin/editar-alternativa/' . $alternativa['id_alternativa']) ?>">
                            Editar
                        </a>

                        <form method="POST"
                              action="<?= url('admin/excluir-alternativa/' . $alternativa['id_alternativa']) ?>"
                              onsubmit="return confirm('Deseja excluir esta alternativa?')">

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