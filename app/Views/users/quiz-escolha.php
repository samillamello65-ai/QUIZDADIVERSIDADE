<section class="quiz-escolha">

    <div class="quiz-escolha-conteudo">

        <span class="quiz-etiqueta">QUIZ DIVERSIDADE</span>

        <h1>Vamos explorar as culturas?</h1>

        <p>
            Escolha uma categoria e o nível de dificuldade
            para começar sua experiência.
        </p>

        <form method="post" action="<?= url('user/quiz') ?>">

            <input type="hidden" name="csrf"
                   value="<?= e($csrf) ?>">

            <label for="categoria">Escolha uma categoria</label>

            <select name="categoria" id="categoria" required>
                <option value="">Selecione uma categoria</option>
                <option value="norte">Região Norte</option>
                <option value="nordeste">Região Nordeste</option>
                <option value="centro-oeste">Região Centro-Oeste</option>
                <option value="sudeste">Região Sudeste</option>
                <option value="sul">Região Sul</option>
                <option value="indigenas">Povos indígenas</option>
            </select>

            <label for="nivel">Escolha o nível</label>

            <select name="nivel" id="nivel" required>
                <option value="">Selecione a dificuldade</option>
                <option value="facil">Fácil</option>
                <option value="medio">Médio</option>
                <option value="dificil">Difícil</option>
            </select>

            <button type="submit" class="btn-comecar-quiz">
                Começar quiz
            </button>

        </form>

    </div>

</section>
