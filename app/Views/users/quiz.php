<div class="quiz-container">

    <h1>Quiz Diversidade</h1>
    <p>
    Categoria: <?= e($categoriaNome) ?>
</p>

<p>
    Dificuldade: <?= e($nivelNome) ?>
</p>

    <p class="subtitulo">
        Conhecimento, respeito e inclusão começam com você!
    </p>

    <div class="progresso">
        <div id="barraProgresso"></div>
    </div>

    <p id="contadorPergunta"></p>

    <form action="<?= url('user/resultado') ?>" method="POST" id="formQuiz">
        <input type="hidden" name="categoria"
       value="<?= htmlspecialchars($categoria, ENT_QUOTES, 'UTF-8') ?>">

<input type="hidden" name="nivel"
       value="<?= htmlspecialchars($nivel, ENT_QUOTES, 'UTF-8') ?>">

        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

        <?php foreach ($perguntas as $id => $pergunta): ?>

            <section class="pergunta etapa-quiz"
                     style="display: none;">

                <h3>
                    <?= (int) $id ?>.
                    <?= e($pergunta['pergunta']) ?>
                </h3>

                <?php foreach ($pergunta['opcoes'] as $letra => $opcao): ?>

                    <label>
                        <input
                            type="radio"
                            name="respostas[<?= (int) $id ?>]"
                            value="<?= e($letra) ?>"
                        >
                        <?= e($opcao) ?>
                    </label>

                <?php endforeach; ?>

            </section>

        <?php endforeach; ?>

        <div class="botoes-quiz">
            <button type="button" id="voltar" onclick="voltarPergunta()">
                Voltar
            </button>

            <button type="button" id="proxima" onclick="proximaPergunta()">
                Próxima
            </button>

            <button type="submit" id="finalizar" style="display: none;">
                Finalizar quiz
            </button>
        </div>

    </form>
</div>

<script>
    const etapas = document.querySelectorAll('.etapa-quiz');
    const barra = document.getElementById('barraProgresso');
    const contador = document.getElementById('contadorPergunta');

    let atual = 0;

    function mostrarPergunta() {
        etapas.forEach((etapa, indice) => {
            etapa.style.display = indice === atual ? 'block' : 'none';
        });

        contador.textContent =
            `Pergunta ${atual + 1} de ${etapas.length}`;

        barra.style.width =
            ((atual + 1) / etapas.length * 100) + '%';

        document.getElementById('voltar').style.display =
            atual === 0 ? 'none' : 'block';

        document.getElementById('proxima').style.display =
            atual === etapas.length - 1 ? 'none' : 'block';

        document.getElementById('finalizar').style.display =
            atual === etapas.length - 1 ? 'block' : 'none';
    }

    function respostaSelecionada() {
        return etapas[atual].querySelector('input[type="radio"]:checked');
    }

    function proximaPergunta() {
        if (!respostaSelecionada()) {
            alert('Escolha uma alternativa antes de continuar!');
            return;
        }

        atual++;
        mostrarPergunta();
    }

    function voltarPergunta() {
        if (atual > 0) {
            atual--;
            mostrarPergunta();
        }
    }

    document.getElementById('formQuiz').addEventListener('submit', function(event) {
        if (!respostaSelecionada()) {
            event.preventDefault();
            alert('Escolha uma alternativa antes de finalizar!');
        }
    });

    mostrarPergunta();
</script>