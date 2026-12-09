<h1><?= e($title) ?></h1>

<h2>Bem-vindo ao Painel Administrativo!</h2>

<p>Gerencie as informações do Quiz Diversidade.</p>

<ul>
    <li>
        <a href="<?= url('user/index') ?>">
            Gerenciar usuários
        </a>
    </li>
<li>
    <a href="<?= url('admin/categorias') ?>">
        Gerenciar categorias
    </a>
</li>
<li>
    <a href="<?= url('admin/perguntas') ?>">
        Gerenciar perguntas
    </a>
</li>
<li>
    <a href="<?= url('admin/alternativas') ?>">
        Gerenciar alternativas
    </a>
</li>
<li>
    <a href="<?= url('admin/respostas') ?>">
        Histórico de respostas
    </a>
</li>
    <li>
        <a href="<?= url('user/home') ?>">
            Voltar ao quiz
        </a>
    </li>
</ul>