<?php

namespace App\Models;

use PDO;

class Alternativa
{
    // Listar todas as alternativas
    public static function all(): array
    {
        return Database::connect()
            ->query(
                'SELECT a.*, p.enunciado AS pergunta_enunciado
                 FROM alternativa a
                 INNER JOIN pergunta p
                 ON a.id_pergunta = p.id_pergunta
                 ORDER BY a.id_alternativa'
            )
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    // Buscar alternativa pelo ID
    public static function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT * FROM alternativa WHERE id_alternativa = ?'
        );

        $stmt->execute([$id]);

        $alternativa = $stmt->fetch(PDO::FETCH_ASSOC);

        return $alternativa ?: null;
    }

    // Cadastrar alternativa
    public static function create(
        string $texto,
        ?string $letra,
        int $correta,
        int $id_pergunta
    ): bool {
        $stmt = Database::connect()->prepare(
            'INSERT INTO alternativa
             (texto, letra, correta, id_pergunta)
             VALUES (?, ?, ?, ?)'
        );

        return $stmt->execute([
            $texto,
            $letra,
            $correta,
            $id_pergunta
        ]);
    }

    // Atualizar alternativa
    public static function update(
        int $id,
        string $texto,
        ?string $letra,
        int $correta,
        int $id_pergunta
    ): bool {
        $stmt = Database::connect()->prepare(
            'UPDATE alternativa
             SET texto = ?, letra = ?, correta = ?, id_pergunta = ?
             WHERE id_alternativa = ?'
        );

        return $stmt->execute([
            $texto,
            $letra,
            $correta,
            $id_pergunta,
            $id
        ]);
    }

    // Excluir alternativa
    public static function delete(int $id): bool
    {
        $stmt = Database::connect()->prepare(
            'DELETE FROM alternativa WHERE id_alternativa = ?'
        );

        return $stmt->execute([$id]);
    }
}