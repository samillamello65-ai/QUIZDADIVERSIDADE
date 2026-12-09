<?php

namespace App\Controllers;

use App\Models\Categoria;
use  App\Models\Pergunta;
use App\Models\Alternativa;

class AdminController extends Controller
{    
// Verificar se o usuário é administrador
    private function verificarAdmin(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . url('user/login'));
            exit;
        }

        if (($_SESSION['user_role'] ?? '') !== 'admin') {
            http_response_code(403);
            exit('Acesso negado. Somente administradores podem acessar esta página.');
        }
    }

    
    public function dashboard(): void
    {
        $this->verificarAdmin();

        $this->render('admin/dashboard', [
            'title' => 'Painel Administrativo',
        ]);
    }

    // Listar categorias
    public function categorias(): void
    {
        $this->verificarAdmin();

        $this->render('admin/categorias', [
            'title' => 'Gerenciar Categorias',
            'categorias' => Categoria::all(),
        ]);
    }

    // Exibir formulário de cadastro
    public function criarCategoria(): void
    {
        $this->verificarAdmin();

        $this->render('admin/categoria-form', [
            'title' => 'Nova Categoria',
            'categoria' => null,
        ]);
    }

    // Salvar nova categoria
    public function salvarCategoria(): void
    {
        $this->verificarAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido.');
        }

        $nome = trim($_POST['nome'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $tema = trim($_POST['tema'] ?? '');
        $nivel = trim($_POST['nivel'] ?? '');

        if ($nome === '') {
            exit('O nome da categoria é obrigatório.');
        }

        Categoria::create(
            $nome,
            $descricao !== '' ? $descricao : null,
            $tema !== '' ? $tema : null,
            $nivel !== '' ? $nivel : null
        );

        header('Location: ' . url('admin/categorias'));
        exit;
    }

    // Exibir formulário de edição
    public function editarCategoria(string $id): void
    {
        $this->verificarAdmin();

        $categoria = Categoria::find((int) $id);

        if (!$categoria) {
            http_response_code(404);
            exit('Categoria não encontrada.');
        }

        $this->render('admin/categoria-form', [
            'title' => 'Editar Categoria',
            'categoria' => $categoria,
        ]);
    }

    // Atualizar categoria
    public function atualizarCategoria(string $id): void
    {
        $this->verificarAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido.');
        }

        $nome = trim($_POST['nome'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $tema = trim($_POST['tema'] ?? '');
        $nivel = trim($_POST['nivel'] ?? '');

        if ($nome === '') {
            exit('O nome da categoria é obrigatório.');
        }

        Categoria::update(
            (int) $id,
            $nome,
            $descricao !== '' ? $descricao : null,
            $tema !== '' ? $tema : null,
            $nivel !== '' ? $nivel : null
        );

        header('Location: ' . url('admin/categorias'));
        exit;
    }

    // Excluir categoria
    public function excluirCategoria(string $id): void
    {
        $this->verificarAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido.');
        }

        Categoria::delete((int) $id);

        header('Location: ' . url('admin/categorias'));
        exit;
    }
    // Listar perguntas
    public function perguntas(): void
    {
        $this->verificarAdmin();

        $this->render('admin/perguntas', [
            'title' => 'Gerenciar Perguntas',
            'perguntas' => Pergunta::all(),
        ]);
    }

    // Abrir formulário de cadastro
    public function criarPergunta(): void
    {
        $this->verificarAdmin();

        $this->render('admin/pergunta-form', [
            'title' => 'Nova Pergunta',
            'pergunta' => null,
            'categorias' => Categoria::all(),
        ]);
    }

    // Salvar pergunta
    public function salvarPergunta(): void
    {
        $this->verificarAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido.');
        }

        $enunciado = trim($_POST['enunciado'] ?? '');
        $dificuldade = trim($_POST['dificuldade'] ?? '');
        $resposta = trim($_POST['resposta_correta'] ?? '');
        $idCategoria = $_POST['id_categoria'] ?? '';

        if ($enunciado === '') {
            exit('O enunciado é obrigatório.');
        }

        Pergunta::create(
            $enunciado,
            $dificuldade !== '' ? $dificuldade : null,
            $resposta !== '' ? $resposta : null,
            $idCategoria !== '' ? (int) $idCategoria : null
        );

        header('Location: ' . url('admin/perguntas'));
        exit;
    }

    // Abrir formulário de edição
    public function editarPergunta(string $id): void
    {
        $this->verificarAdmin();

        $pergunta = Pergunta::find((int) $id);

        if (!$pergunta) {
            http_response_code(404);
            exit('Pergunta não encontrada.');
        }

        $this->render('admin/pergunta-form', [
            'title' => 'Editar Pergunta',
            'pergunta' => $pergunta,
            'categorias' => Categoria::all(),
        ]);
    }

    // Atualizar pergunta
    public function atualizarPergunta(string $id): void
    {
        $this->verificarAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido.');
        }

        $enunciado = trim($_POST['enunciado'] ?? '');
        $dificuldade = trim($_POST['dificuldade'] ?? '');
        $resposta = trim($_POST['resposta_correta'] ?? '');
        $idCategoria = $_POST['id_categoria'] ?? '';

        if ($enunciado === '') {
            exit('O enunciado é obrigatório.');
        }

        Pergunta::update(
            (int) $id,
            $enunciado,
            $dificuldade !== '' ? $dificuldade : null,
            $resposta !== '' ? $resposta : null,
            $idCategoria !== '' ? (int) $idCategoria : null
        );

        header('Location: ' . url('admin/perguntas'));
        exit;
    }

    // Excluir pergunta
    public function excluirPergunta(string $id): void
    {
        $this->verificarAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido.');
        }

        Pergunta::delete((int) $id);

        header('Location: ' . url('admin/perguntas'));
        exit;
    }
    // Listar alternativas
    public function alternativas(): void
    {
        $this->verificarAdmin();

        $this->render('admin/alternativas', [
            'title' => 'Gerenciar Alternativas',
            'alternativas' => Alternativa::all(),
        ]);
    }

    // Abrir formulário de cadastro
    public function criarAlternativa(): void
    {
        $this->verificarAdmin();

        $this->render('admin/alternativa-form', [
            'title' => 'Nova Alternativa',
            'alternativa' => null,
            'perguntas' => Pergunta::all(),
        ]);
    }

    // Salvar alternativa
    public function salvarAlternativa(): void
    {
        $this->verificarAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido.');
        }

        $texto = trim($_POST['texto'] ?? '');
        $letra = trim($_POST['letra'] ?? '');
        $correta = (int) ($_POST['correta'] ?? 0);
        $idPergunta = (int) ($_POST['id_pergunta'] ?? 0);

        if ($texto === '' || $idPergunta <= 0) {
            exit('Preencha o texto e selecione uma pergunta.');
        }

        if (!in_array($correta, [0, 1], true)) {
            exit('Valor de resposta correta inválido.');
        }

        if (!Pergunta::find($idPergunta)) {
            exit('Pergunta não encontrada.');
        }

        Alternativa::create(
            $texto,
            $letra !== '' ? $letra : null,
            $correta,
            $idPergunta
        );

        header('Location: ' . url('admin/alternativas'));
        exit;
    }

    // Abrir formulário de edição
    public function editarAlternativa(string $id): void
    {
        $this->verificarAdmin();

        $alternativa = Alternativa::find((int) $id);

        if (!$alternativa) {
            http_response_code(404);
            exit('Alternativa não encontrada.');
        }

        $this->render('admin/alternativa-form', [
            'title' => 'Editar Alternativa',
            'alternativa' => $alternativa,
            'perguntas' => Pergunta::all(),
        ]);
    }

    // Atualizar alternativa
    public function atualizarAlternativa(string $id): void
    {
        $this->verificarAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido.');
        }

        $texto = trim($_POST['texto'] ?? '');
        $letra = trim($_POST['letra'] ?? '');
        $correta = (int) ($_POST['correta'] ?? 0);
        $idPergunta = (int) ($_POST['id_pergunta'] ?? 0);

        if ($texto === '' || $idPergunta <= 0) {
            exit('Preencha o texto e selecione uma pergunta.');
        }

        if (!in_array($correta, [0, 1], true)) {
            exit('Valor de resposta correta inválido.');
        }

        if (!Pergunta::find($idPergunta)) {
            exit('Pergunta não encontrada.');
        }

        Alternativa::update(
            (int) $id,
            $texto,
            $letra !== '' ? $letra : null,
            $correta,
            $idPergunta
        );

        header('Location: ' . url('admin/alternativas'));
        exit;
    }

    // Excluir alternativa
    public function excluirAlternativa(string $id): void
    {
        $this->verificarAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido.');
        }

        Alternativa::delete((int) $id);

        header('Location: ' . url('admin/alternativas'));
        exit;
    }
    // Histórico de respostas dos usuários
    public function respostas(): void
    {
        $this->verificarAdmin();

        $pdo = \App\Models\Database::connect();

        $sql = "
            SELECT
                u.name,
                u.last_name,
                p.enunciado,
                a.texto AS alternativa_escolhida,
                a.letra,
                a.correta,
                r.data_resposta
            FROM resposta r
            INNER JOIN users u
                ON u.id = r.id_user
            INNER JOIN pergunta p
                ON p.id_pergunta = r.id_pergunta
            LEFT JOIN alternativa a
                ON a.id_alternativa = r.id_alternativa
            ORDER BY r.data_resposta DESC, r.id_resposta DESC
        ";

        $respostas = $pdo->query($sql)->fetchAll(\PDO::FETCH_ASSOC);

        $this->render('admin/respostas', [
            'title' => 'Histórico de Respostas',
            'respostas' => $respostas,
        ]);
    }
}