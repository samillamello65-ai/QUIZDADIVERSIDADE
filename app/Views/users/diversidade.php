<section class="culturas">
    <div class="culturas-titulo">
        <span>RIQUEZA CULTURAL BRASILEIRA</span>
        <h1> Conheça culturas do Brasil</h1>
        <p>
            Nosso país é formado por diferentes culturas,
            tradições e costumes. Conheça um pouco da
            riqueza cultural de cada região brasileira!
        </p>
    </div>

    <div class="culturas-grid">

        <article class="cultura-card">
            <img src="<?= asset('img/nordeste.jpg') ?>" alt="Cultura Nordestina">
            <div class="cultura-info">
                <h2>Nordeste</h2>
                <p>
                    Conhecido pelo forró, frevo, maracatu,
                    festas juninas, literatura de cordel e
                    comidas típicas como acarajé, tapioca e cuscuz.
                </p>
            </div>
        </article>

        <article class="cultura-card">
            <img src="<?= asset('img/norte.jpg') ?>" alt="Cultura da Região Norte">
            <div class="cultura-info">
                <h2>Norte</h2>
                <p>
                    Marcado pela influência dos povos indígenas,
                    pelo carimbó, Festival de Parintins e pratos
                    como tacacá e açaí.
                </p>
            </div>
        </article>

        <article class="cultura-card">
            <img src="<?= asset('img/centro-oeste.jpg') ?>" alt="Cultura Centro-Oeste">
            <div class="cultura-info">
                <h2>Centro-Oeste</h2>
                <p>
                    Reúne tradições sertanejas, pantaneiras e
                    indígenas, com músicas, festas populares
                    e pratos como arroz com pequi.
                </p>
            </div>
        </article>

        <article class="cultura-card">
            <img src="<?= asset('img/sudeste.jpg') ?>" alt="Cultura Sudeste">
            <div class="cultura-info">
                <h2>Sudeste</h2>
                <p>
                    Conhecido pelo samba, carnaval, congada,
                    festas religiosas e comidas como pão de
                    queijo e feijoada.
                </p>
            </div>
        </article>

        <article class="cultura-card">
            <img src="<?= asset('img/sul.jpg') ?>" alt="Cultura Sul">
            <div class="cultura-info">
                <h2>Sul</h2>
                <p>
                    Possui influências indígenas e europeias.
                    Destacam-se o chimarrão, churrasco,
                    fandango e festas tradicionais.
                </p>
    </div>
</article>

<article class="cultura-card">
    <img src="<?= asset('img/indigena.jpg') ?>" alt="Cultura Indígena">
    <div class="cultura-info">
        <h2>Cultura Indígena</h2>
        <p>
            Representa os povos originários do Brasil,
            com suas diferentes línguas, pinturas corporais,
            artesanato, tradições, conhecimentos da natureza
            e histórias transmitidas entre gerações.
        </p>
    </div>
</article>
            </div>
        </article>

    </div>
</section>
<a href="<?= url('user/quiz-escolha') ?>" class="botao">
    Começar Quiz
</a>