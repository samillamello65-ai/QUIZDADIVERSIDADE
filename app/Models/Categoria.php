<?php

namespace App\Models;

use PDO;

class Categoria
{
    // Listar todas as categorias
    public static function all(): array
    {
        return Database::connect()
            ->query('SELECT * FROM categoria ORDER BY nome')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    // Buscar uma categoria pelo ID
    public static function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT * FROM categoria WHERE id_categoria = ?'
        );

        $stmt->execute([$id]);

        $categoria = $stmt->fetch(PDO::FETCH_ASSOC);

        return $categoria ?: null;
    }

    // Cadastrar categoria
    public static function create(
        string $nome,
        ?string $descricao,
        ?string $tema,
        ?string $nivel
    ): bool {
        $stmt = Database::connect()->prepare(
            'INSERT INTO categoria (nome, descricao, tema, nivel)
             VALUES (?, ?, ?, ?)'
        );

        return $stmt->execute([
            $nome,
            $descricao,
            $tema,
            $nivel
        ]);
    }

    // Atualizar categoria
    public static function update(
        int $id,
        string $nome,
        ?string $descricao,
        ?string $tema,
        ?string $nivel
    ): bool {
        $stmt = Database::connect()->prepare(
            'UPDATE categoria
             SET nome = ?, descricao = ?, tema = ?, nivel = ?
             WHERE id_categoria = ?'
        );

        return $stmt->execute([
            $nome,
            $descricao,
            $tema,
            $nivel,
            $id
        ]);
    }

    // Excluir categoria
    public static function delete(int $id): bool
    {
        $stmt = Database::connect()->prepare(
            'DELETE FROM categoria WHERE id_categoria = ?'
        );

        return $stmt->execute([$id]);
    }
}