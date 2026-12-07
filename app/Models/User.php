<?php
namespace App\Models;

use PDO;

class User
{
    public static function all(): array
    {
        return Database::connect()
            ->query('SELECT id, name, last_name, email, cpf, birth_date FROM users ORDER BY name')
            ->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id, name, last_name, email, cpf, birth_date FROM users WHERE id = ?'
        );

        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

  
public static function logar($email, $senha): array|false
{
    $stmt = Database::connect()->prepare(
        'SELECT id, name, senha
         FROM users
         WHERE email = ?
         LIMIT 1'
    );

    $stmt->execute([$email]);

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        return false;
    }

    if (!password_verify($senha, $usuario['senha'])) {
        return false;
    }

    return $usuario;
}
    public static function emailExists(string $email): bool
    {
        $stmt = Database::connect()->prepare(
            'SELECT 1 FROM users WHERE email = ?'
        );

        $stmt->execute([$email]);

        return (bool) $stmt->fetchColumn();
    }

    public static function cpfExists(string $cpf): bool
    {
        $stmt = Database::connect()->prepare(
            'SELECT 1 FROM users WHERE cpf = ?'
        );

        $stmt->execute([$cpf]);

        return (bool) $stmt->fetchColumn();
    }

    public static function create(
        string $name,
        string $last_name,
        string $email,
        string $cpf,
        string $birth_date,
        string $senha
    ): int {
        $db = Database::connect();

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
            $senha
        ]);

        return (int) $db->lastInsertId();
    }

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

    public static function delete(int $id): bool
    {
        $stmt = Database::connect()->prepare(
            'DELETE FROM users WHERE id = ?'
        );

        return $stmt->execute([$id]);
    }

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
