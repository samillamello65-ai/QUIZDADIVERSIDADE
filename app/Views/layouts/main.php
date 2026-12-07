
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= e($title ?? 'Quiz Diversidade') ?></title>

    <link rel="icon" href="<?= asset('img/logo.png') ?>">
    <link rel="stylesheet" href="<?= asset('css/estilo.css') ?>">
</head>

<body>

    
<header class="topo">
   <a class="marca" href="<?= url('user/home') ?>">
    <img src="<?= asset('img/logo.png') ?>"
         alt="Logo Quiz Diversidade"
         width="42" height="42">

    <span class="nome-marca">
        Quiz <strong>Diversidade</strong>
    </span>
</a>
<nav class="menu">
    <a href="<?= url('user/home') ?>">Início</a>

    <a href="<?= url('user/equipe') ?>">
        Nossa equipe
    </a>

    <a href="<?= url('user/sobre') ?>">
        Sobre
    </a>

    <a href="<?= url('user/diversidade') ?>">
        Diversidade
    </a>

    <a href="<?= url('user/login') ?>">
        ENTRAR
    </a>
</nav>

</header>


    <main>
        <?= $content ?>
    </main>

    <footer class="rodape">
        <p>Quiz Diversidade</p>
        <span>Conhecer, respeitar e valorizar as diferenças.</span>
    </footer>

    <script src="<?= asset('js/app.js') ?>" defer></script>

</body>
</html>
