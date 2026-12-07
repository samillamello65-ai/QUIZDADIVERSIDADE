<h1><?= e($title) ?></h1>

<form method="post" action="<?= url('user/login') ?>" data-valida-te>

    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">


    <label>E-mail
        <input type="email" name="email"
               value="<?= e($old['email'] ?? '') ?>">
    </label>

    <?php if (isset($errors['email'])): ?>
        <p class="erro"><?= e($errors['email']) ?></p>
    <?php endif; ?>
 
    <label>senha
        <input type="password" name="senha"
               value="<?= e($old['senha'] ?? '') ?>">
    </label>

    <?php if (isset($errors['senha'])): ?>
        <p class="erro"><?= e($errors['senha']) ?></p>
    <?php endif; ?>
    <button type="submit">Salvar</button>

</form>


