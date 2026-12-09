<h1><?= e($title) ?></h1>

<form method="post" action="<?= url('user/logar') ?>">

    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

    <label>E-mail
        <input type="email"
               name="email"
               value="<?= e($old['email'] ?? '') ?>"
               required>
    </label>

    <?php if (isset($errors['email'])): ?>
        <p class="erro"><?= e($errors['email']) ?></p>
    <?php endif; ?>

    <label>Senha
        <input type="password"
               name="senha"
               required>
    </label>

    <?php if (isset($errors['senha'])): ?>
        <p class="erro"><?= e($errors['senha']) ?></p>
    <?php endif; ?>

    <button type="submit">Entrar</button>

</form>

<p>
    Não tem uma conta?
    <a href="<?= url('user/create') ?>">Cadastre-se</a>
</p>