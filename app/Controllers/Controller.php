<?php

namespace App\Controllers;

class Controller
{
    protected function mensagem(string $texto): string
    {
        return $texto;
    }

  protected function render(string $view, array $data = []): void
{
    extract($data);

    $arquivo = __DIR__ . '/../Views/' . $view . '.php';

    if (!is_file($arquivo)) {
        http_response_code(404);
        exit('View não encontrada: ' . $view);
    }

    ob_start();
    require $arquivo;
    $content = ob_get_clean();

    require __DIR__ . '/../Views/layouts/main.php';
}
}