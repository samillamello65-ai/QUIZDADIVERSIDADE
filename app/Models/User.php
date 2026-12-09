<?php

namespace App\Models;

use PDO;

class User
{
    public static function all(): array
    {
        return Database::connect()
            ->query('SELECT id, name, last_name, email, cpf, birth_date FROM users ORDER BY name')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id, name, last_name, email, cpf, birth_date
             FROM users WHERE id = ?'
        );

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

public static function logar(string $email, string $senha): ?array
{
    $stmt = Database::connect()->prepare(
        'SELECT id, senha, role FROM users WHERE email = ? LIMIT 1'
    );

    $stmt->execute([$email]);

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        return null;
    }

    if (empty($usuario['senha'])) {
        return null;
    }

    if (!password_verify($senha, $usuario['senha'])) {
        return null;
    }

    return [
        'id' => (int) $usuario['id'],
        'role' => $usuario['role']
    ];
}
    // Verificar se o e-mail já existe
    public static function emailExists(string $email): bool
    {
        $stmt = Database::connect()->prepare(
            'SELECT 1 FROM users WHERE email = ? LIMIT 1'
        );

        $stmt->execute([$email]);

        return (bool) $stmt->fetchColumn();
    }

    // Verificar se o CPF já existe
    public static function cpfExists(string $cpf): bool
    {
        $stmt = Database::connect()->prepare(
            'SELECT 1 FROM users WHERE cpf = ? LIMIT 1'
        );

        $stmt->execute([$cpf]);

        return (bool) $stmt->fetchColumn();
    }

    // Cadastrar usuário
    public static function create(
        string $name,
        string $last_name,
        string $email,
        string $cpf,
        string $birth_date,
        string $senha
    ): int {
        $db = Database::connect();

        // Evitar criptografar novamente uma senha já criptografada
        $info = password_get_info($senha);

        $senhaHash = $info['algo'] !== null
            ? $senha
            : password_hash($senha, PASSWORD_DEFAULT);

        $stmt = $db->prepare(
            'INSERT INTO users
            (name, last_name, email, cpf, birth_date, senha)
            VALUES (?, ?, ?, ?, ?, ?)'
        );

        $stmt->execute([
            $name,
            $last_name,
            $email,
            $cpf,
            $birth_date,
            $senhaHash
        ]);

        return (int) $db->lastInsertId();
    }

    // Atualizar usuário
    public static function update(
        int $id,
        string $name,
        string $last_name,
        string $email,
        string $cpf,
        string $birth_date
    ): bool {
        $stmt = Database::connect()->prepare(
            'UPDATE users
             SET name = ?, last_name = ?, email = ?, cpf = ?, birth_date = ?
             WHERE id = ?'
        );

        return $stmt->execute([
            $name,
            $last_name,
            $email,
            $cpf,
            $birth_date,
            $id
        ]);
    }

    // Excluir usuário
    public static function delete(int $id): bool
    {
        $stmt = Database::connect()->prepare(
            'DELETE FROM users WHERE id = ?'
        );

        return $stmt->execute([$id]);
    }

    // Buscar usuário pelo e-mail
    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT * FROM users WHERE email = ? LIMIT 1'
        );

        $stmt->execute([$email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }
}