<h1>Histórico de Respostas</h1>

<p>Acompanhe as respostas registradas pelos usuários.</p>

<?php if (empty($respostas)): ?>

    <p>Nenhuma resposta registrada ainda.</p>

<?php else: ?>

<table>
    <thead>
        <tr>
            <th>Usuário</th>
            <th>Pergunta</th>
            <th>Alternativa escolhida</th>
            <th>Resultado</th>
            <th>Data</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($respostas as $resposta): ?>
            <tr>
                <td>
                    <?= e(trim(($resposta['name'] ?? '') . ' ' . ($resposta['last_name'] ?? ''))) ?>
                </td>

                <td><?= e($resposta['enunciado'] ?? '') ?></td>

                <td>
                    <?= e(($resposta['letra'] ?? '') . ' - ' . ($resposta['alternativa_escolhida'] ?? '')) ?>
                </td>

                <td>
                    <?= (int)($resposta['correta'] ?? 0) === 1 ? 'Acertou' : 'Errou' ?>
                </td>

                <td><?= e($resposta['data_resposta'] ?? '') ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php endif; ?>

<p>
    <a href="<?= url('admin/dashboard') ?>">Voltar ao painel</a>
</p>