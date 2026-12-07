<h1>Resultado do Quiz Diversidade</h1>

<h2>Obrigada por participar!</h2>

<div class="resultado-quiz">

    <p>
        <strong>Total de perguntas:</strong>
        <?= (int) $total ?>
    </p>

    <p>
        <strong>Acertos:</strong>
        <?= (int) $acertos ?>
    </p>

    <p>
        <strong>Erros:</strong>
        <?= (int) $erros ?>
    </p>

    <h2>
        Pontuação: <?= (int) $pontuacao ?> pontos
    </h2>

    <?php if ($acertos === $total): ?>

        <p>Excelente! Você acertou todas as perguntas!</p>

    <?php elseif ($acertos >= 3): ?>

        <p>Muito bem! Você demonstrou bons conhecimentos!</p>

    <?php else: ?>

        <p>Continue aprendendo! Respeitar a diversidade é muito importante!</p>

    <?php endif; ?>

    <a href="<?= url('user/quiz-escolha') ?>" class="botao">
    Jogar novamente
</a>

</div>