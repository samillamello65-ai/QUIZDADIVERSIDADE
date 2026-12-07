<?php
$editing = isset($user);
$formAction = $editing ? 'user/update' : 'user/store';
?>

<h1><?= e($title) ?></h1>

<form method="post" action="<?= url($formAction) ?>">

    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

    <?php if ($editing): ?>
        <input type="hidden" name="id" value="<?= e($user['id']) ?>">
    <?php endif; ?>

    <label>Nome
        <input type="text" name="name"
               value="<?= e($old['name'] ?? '') ?>">
    </label>

    <?php if (isset($errors['name'])): ?>
        <p class="erro"><?= e($errors['name']) ?></p>
    <?php endif; ?>

    <label>Sobrenome
        <input type="text" name="last_name"
               value="<?= e($old['last_name'] ?? '') ?>">
    </label>

    <?php if (isset($errors['last_name'])): ?>
        <p class="erro"><?= e($errors['last_name']) ?></p>
    <?php endif; ?>

    <label>E-mail
        <input type="email" name="email"
               value="<?= e($old['email'] ?? '') ?>">
    </label>

    <?php if (isset($errors['email'])): ?>
        <p class="erro"><?= e($errors['email']) ?></p>
    <?php endif; ?>

<?php if (!$editing): ?>
    <label>Senha
        <input
            type="password"
            name="senha"
            minlength="8"
            autocomplete="new-password"
            required
        >
    </label>
<?php endif; ?>

    <label>CPF
        <input type="text" name="cpf" maxlength="11"
               value="<?= e($old['cpf'] ?? '') ?>">
    </label>

    <?php if (isset($errors['cpf'])): ?>
        <p class="erro"><?= e($errors['cpf']) ?></p>
    <?php endif; ?>

    <label>Data de nascimento
        <input type="date" name="birth_date"
               value="<?= e($old['birth_date'] ?? '') ?>">
    </label>

    <?php if (isset($errors['birth_date'])): ?>
        <p class="erro"><?= e($errors['birth_date']) ?></p>
    <?php endif; ?>

    <button type="submit">
        <?= $editing ? 'Atualizar usuário' : 'Cadastrar usuário' ?>
    </button>

</form>
