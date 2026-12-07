<?php

namespace App\Validators;

class UserValidator
{
    /** @return array<string,string> campo => mensagem de erro */
    public function validate(array $input): array
    {
        $errors = [];

        $name = $input['name'] ?? '';

        if (!is_string($name) || trim($name) === '') {
            $errors['name'] = 'Informe o nome.';
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = 'O nome deve ter no máximo 100 caracteres.';
        }

        $last_name = $input['last_name'] ?? '';

        if (!is_string($last_name) || trim($last_name) === '') {
            $errors['last_name'] = 'Informe o sobrenome.';
        } elseif (mb_strlen($last_name) > 100) {
            $errors['last_name'] = 'O sobrenome deve ter no máximo 100 caracteres.';
        }

        $email = $input['email'] ?? '';

        if (
            !is_string($email) ||
            mb_strlen($email) > 150 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            $errors['email'] = 'Informe um e-mail válido.';
        }

        $cpf = $input['cpf'] ?? '';

        if (!is_string($cpf) || !preg_match('/^[0-9]{11}$/', $cpf)) {
            $errors['cpf'] = 'Informe um CPF com 11 números, sem pontos ou traços.';
        }

        $birth_date = $input['birth_date'] ?? '';

        $date = is_string($birth_date)
            ? \DateTime::createFromFormat('!Y-m-d', $birth_date)
            : false;

        if (
            !$date ||
            $date->format('Y-m-d') !== $birth_date
        ) {
            $errors['birth_date'] = 'Informe uma data de nascimento válida.';
        }

        return $errors;
    }
}