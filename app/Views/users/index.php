<h1 class="titulo-usuarios"><?= e($title) ?></h1>

<p class="subtitulo-usuarios">
    Usuários cadastrados no Quiz Diversidade
</p>

<ul class="usuarios-lista">
<?php foreach ($users as $u): ?>
    <li class="usuario-item">

        <div class="usuario-info">
            <span class="usuario-id">Usuário #<?= (int) $u['id'] ?></span>

            <strong><?= e($u['name']) ?></strong>

            <span class="usuario-email"><?= e($u['email']) ?></span>
        </div>

        <div class="usuario-acoes">

            <a class="btn-editar"
               href="<?= url('user/edit/' . (int) $u['id']) ?>">
                Editar
            </a>

            <form method="post"
                  action="<?= url('user/delete') ?>"
                  onsubmit="return confirm('Deseja excluir este usuário?')">

                <input type="hidden" name="csrf"
                       value="<?= e($csrf) ?>">

                <input type="hidden" name="id"
                       value="<?= (int) $u['id'] ?>">

                <button class="btn-excluir" type="submit">
                    Excluir
                </button>
            </form>

        </div>
    </li>
<?php endforeach; ?>
</ul>