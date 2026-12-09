<h1><?= e($title) ?></h1>

<p>Gerenciamento das categorias do Quiz Diversidade.</p>

<a href="<?= url('admin/criar-categoria') ?>">
    + Nova categoria
</a>

<hr>

<?php if (empty($categorias)): ?>

    <p>Nenhuma categoria cadastrada.</p>

<?php else: ?>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Tema</th>
                <th>Nível</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($categorias as $categoria): ?>
                <tr>
                    <td><?= e($categoria['id_categoria']) ?></td>
                    <td><?= e($categoria['nome']) ?></td>
                    <td><?= e($categoria['descricao'] ?? '') ?></td>
                    <td><?= e($categoria['tema'] ?? '') ?></td>
                    <td><?= e($categoria['nivel'] ?? '') ?></td>

                    <td>
                        <a href="<?= url('admin/editar-categoria/' . $categoria['id_categoria']) ?>">
                            Editar
                        </a>

                        <form method="POST"
                              action="<?= url('admin/excluir-categoria/' . $categoria['id_categoria']) ?>"
                              onsubmit="return confirm('Deseja excluir esta categoria?')">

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