<?php

namespace App\Models;

use PDO;

class Pergunta
{
    // Listar perguntas
    public static function all(): array
    {
        return Database::connect()
            ->query(
                'SELECT p.*, c.nome AS categoria_nome
                 FROM pergunta p
                 LEFT JOIN categoria c
                 ON p.id_categoria = c.id_categoria
                 ORDER BY p.id_pergunta'
            )
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    // Buscar pergunta pelo ID
    public static function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT * FROM pergunta WHERE id_pergunta = ?'
        );

        $stmt->execute([$id]);

        $pergunta = $stmt->fetch(PDO::FETCH_ASSOC);

        return $pergunta ?: null;
    }

    // Cadastrar pergunta
    public static function create(
        string $enunciado,
        ?string $dificuldade,
        ?string $resposta_correta,
        ?int $id_categoria
    ): bool {
        $stmt = Database::connect()->prepare(
            'INSERT INTO pergunta
            (enunciado, dificuldade, resposta_correta, id_categoria)
            VALUES (?, ?, ?, ?)'
        );

        return $stmt->execute([
            $enunciado,
            $dificuldade,
            $resposta_correta,
            $id_categoria
        ]);
    }

    // Atualizar pergunta
    public static function update(
        int $id,
        string $enunciado,
        ?string $dificuldade,
        ?string $resposta_correta,
        ?int $id_categoria
    ): bool {
        $stmt = Database::connect()->prepare(
            'UPDATE pergunta
             SET enunciado = ?,
                 dificuldade = ?,
                 resposta_correta = ?,
                 id_categoria = ?
             WHERE id_pergunta = ?'
        );

        return $stmt->execute([
            $enunciado,
            $dificuldade,
            $resposta_correta,
            $id_categoria,
            $id
        ]);
    }

    // Excluir pergunta
    public static function delete(int $id): bool
    {
        $stmt = Database::connect()->prepare(
            'DELETE FROM pergunta WHERE id_pergunta = ?'
        );

        return $stmt->execute([$id]);
    }
}