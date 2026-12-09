<?php

namespace App\Controllers;
use App\Models\User;
use App\Validators\UserValidator;

class UserController extends Controller
  {
    public function home(): void
    {
        $this->render('users/home', [
            'title' => 'Quiz Diversidade',
        ]);
    }

    public function equipe(): void
    {
        $this->render('users/equipe', [
            'title' => 'Nossa equipe',
        ]);
    }

    public function sobre(): void
    {
        $this->render('users/sobre', [
            'title' => 'Sobre o projeto',
        ]);
    }

public function diversidade(): void
{
    $this->render('users/diversidade', [
        'title' => 'Diversidade cultural',
    ]);
}

public function quizEscolha(): void
{
    $this->render('users/quiz-escolha', [
        'title' => 'Escolha seu quiz',
        'csrf' => $this->csrfToken(),
    ]);
}

 public function quiz(): void
{

    $categorias = [
        'norte' => 'Região Norte',
        'nordeste' => 'Região Nordeste',
        'centro-oeste' => 'Região Centro-Oeste',
        'sudeste' => 'Região Sudeste',
        'sul' => 'Região Sul',
        'indigenas' => 'Povos indígenas',
    ];

    $niveis = [
        'facil' => 'Fácil',
        'medio' => 'Médio',
        'dificil' => 'Difícil',
    ];

    $categoria = $_POST['categoria'] ?? $_GET['categoria'] ?? '';
$nivel = $_POST['nivel'] ?? $_GET['nivel'] ?? '';

    if (!isset($categorias[$categoria]) || !isset($niveis[$nivel])) {
        http_response_code(400);
        exit('Categoria ou dificuldade inválida.');
    }

    $perguntas = array_filter(
        $this->perguntas(),
        function ($pergunta) use ($categoria, $nivel) {
            return ($pergunta['categoria'] ?? '') === $categoria
                && ($pergunta['nivel'] ?? '') === $nivel;
        }
    );

    $perguntas = array_values($perguntas);

    foreach ($perguntas as &$pergunta) {
        unset($pergunta['correta']);
        unset($pergunta['categoria']);
        unset($pergunta['nivel']);
    }
    unset($pergunta);

    $this->render('users/quiz', [
        'title' => 'Quiz Diversidade',
        'perguntas' => $perguntas,
        'categoriaNome' => $categorias[$categoria],
        'categoria' => $categoria,
'nivel' => $nivel,
        'nivelNome' => $niveis[$nivel],
        'csrf' => $this->csrfToken(),
    ]);


}
public function resultado(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Método não permitido');
    }

    $this->checkCsrf();

    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . url('user/login'));
        exit;
    }

    $categoria = $_POST['categoria'] ?? '';
    $nivel = $_POST['nivel'] ?? '';
    $respostas = $_POST['respostas'] ?? [];

    $perguntas = array_filter(
        $this->perguntas(),
        function ($pergunta) use ($categoria, $nivel) {
            return ($pergunta['categoria'] ?? '') === $categoria
                && ($pergunta['nivel'] ?? '') === $nivel;
        }
    );

    $perguntas = array_values($perguntas);

    $acertos = 0;
    $pdo = \App\Models\Database::connect();

    $categorias = [
        'nordeste' => 'Nordeste',
        'norte' => 'Norte',
        'centro-oeste' => 'Centro-Oeste',
        'sudeste' => 'Sudeste',
        'sul' => 'Sul',
        'indigenas' => 'Indígenas',
    ];

    if (!isset($categorias[$categoria])) {
        exit('Categoria inválida.');
    }

    try {
        $pdo->beginTransaction();

        $buscarResposta = $pdo->prepare(
            'SELECT p.id_pergunta, a.id_alternativa
             FROM pergunta p
             INNER JOIN categoria c
                ON c.id_categoria = p.id_categoria
             INNER JOIN alternativa a
                ON a.id_pergunta = p.id_pergunta
             WHERE p.enunciado = ?
               AND p.dificuldade = ?
               AND c.nome = ?
               AND a.letra = ?
             LIMIT 1'
        );

        $salvarResposta = $pdo->prepare(
            'INSERT INTO resposta
             (id_user, id_pergunta, data_resposta, id_alternativa)
             VALUES (?, ?, ?, ?)'
        );

        foreach ($perguntas as $id => $pergunta) {
            if (
                isset($respostas[$id]) &&
                $respostas[$id] === $pergunta['correta']
            ) {
                $acertos++;
            }

            if (!isset($respostas[$id])) {
                continue;
            }

            $letra = $respostas[$id];

            if (!isset($pergunta['opcoes'][$letra])) {
                continue;
            }

            $buscarResposta->execute([
                $pergunta['pergunta'],
                $nivel,
                $categorias[$categoria],
                $letra
            ]);

            $registro = $buscarResposta->fetch(\PDO::FETCH_ASSOC);

            if (!$registro) {
                throw new \RuntimeException(
                    'Não foi possível localizar uma alternativa no banco.'
                );
            }

            $salvarResposta->execute([
                (int) $_SESSION['user_id'],
                (int) $registro['id_pergunta'],
                date('Y-m-d'),
                (int) $registro['id_alternativa']
            ]);
        }

        $pdo->commit();

    } catch (\Throwable $erro) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        exit('Erro ao salvar respostas: ' . $erro->getMessage());
    }

    $total = count($perguntas);
    $erros = $total - $acertos;
    $pontuacao = $acertos * 10;

    $this->render('users/resultado', [
        'title' => 'Resultado do Quiz',
        'acertos' => $acertos,
        'erros' => $erros,
        'pontuacao' => $pontuacao,
        'total' => $total,
    ]);
}



private function perguntas(): array
{
    return [
       1 => [
    'categoria' => 'nordeste',
    'nivel' => 'facil',
    'pergunta' => 'Qual dança tradicional é muito conhecida nas festas juninas do Nordeste?',
    'opcoes' => [
        'A' => 'Forró',
        'B' => 'Ballet',
        'C' => 'Tango',
        'D' => 'Samba-rock',
    ],
    'correta' => 'A',
],

2 => [
    'categoria' => 'nordeste',
    'nivel' => 'facil',
    'pergunta' => 'Qual manifestação cultural pernambucana é conhecida por seus passos rápidos e sombrinhas coloridas?',
    'opcoes' => [
        'A' => 'Carimbó',
        'B' => 'Frevo',
        'C' => 'Chula',
        'D' => 'Siriri',
    ],
    'correta' => 'B',
],

3 => [
    'categoria' => 'nordeste',
    'nivel' => 'facil',
    'pergunta' => 'Qual alimento é feito principalmente de milho e bastante consumido no Nordeste?',
    'opcoes' => [
        'A' => 'Polenta italiana',
        'B' => 'Pinhão cozido',
        'C' => 'Cuscuz',
        'D' => 'Barreado',
    ],
    'correta' => 'C',
],

4 => [
    'categoria' => 'nordeste',
    'nivel' => 'facil',
    'pergunta' => 'Qual festa popular é muito celebrada em junho no Nordeste?',
    'opcoes' => [
        'A' => 'Festa junina',
        'B' => 'Oktoberfest',
        'C' => 'Festa da Uva',
        'D' => 'Festival de Parintins',
    ],
    'correta' => 'A',
],

5 => [
    'categoria' => 'nordeste',
    'nivel' => 'facil',
    'pergunta' => 'Qual instrumento musical é muito utilizado no forró tradicional?',
    'opcoes' => [
        'A' => 'Violino',
        'B' => 'Harpa',
        'C' => 'Flauta transversal',
        'D' => 'Sanfona',
    ],
    'correta' => 'D',
],
6 => [
    'categoria' => 'nordeste',
    'nivel' => 'medio',
    'pergunta' => 'Qual manifestação cultural reúne música, dança e elementos de origem afro-brasileira, sendo tradicional em Pernambuco?',
    'opcoes' => [
        'A' => 'Maracatu',
        'B' => 'Vanerão',
        'C' => 'Fandango gaúcho',
        'D' => 'Congada mineira',
    ],
    'correta' => 'A',
],

7 => [
    'categoria' => 'nordeste',
    'nivel' => 'medio',
    'pergunta' => 'A literatura de cordel é tradicionalmente divulgada por meio de:',
    'opcoes' => [
        'A' => 'Esculturas de pedra',
        'B' => 'Folhetos com versos e histórias',
        'C' => 'Partituras de ópera',
        'D' => 'Pinturas em porcelana',
    ],
    'correta' => 'B',
],

8 => [
    'categoria' => 'nordeste',
    'nivel' => 'medio',
    'pergunta' => 'Qual estado nordestino é especialmente associado à tradição do bumba meu boi no Maranhão?',
    'opcoes' => [
        'A' => 'Sergipe',
        'B' => 'Alagoas',
        'C' => 'Maranhão',
        'D' => 'Paraíba',
    ],
    'correta' => 'C',
],

9 => [
    'categoria' => 'nordeste',
    'nivel' => 'medio',
    'pergunta' => 'Qual instrumento de percussão é muito utilizado no samba de roda e em diversas manifestações afro-brasileiras?',
    'opcoes' => [
        'A' => 'Pandeiro',
        'B' => 'Oboé',
        'C' => 'Trompa',
        'D' => 'Clarinete',
    ],
    'correta' => 'A',
],

10 => [
    'categoria' => 'nordeste',
    'nivel' => 'medio',
    'pergunta' => 'O acarajé é um alimento tradicional associado principalmente à cultura de qual estado?',
    'opcoes' => [
        'A' => 'Ceará',
        'B' => 'Bahia',
        'C' => 'Piauí',
        'D' => 'Rio Grande do Norte',
    ],
    'correta' => 'B',
],
11 => [
    'categoria' => 'nordeste',
    'nivel' => 'dificil',
    'pergunta' => 'O samba de roda do Recôncavo Baiano foi reconhecido internacionalmente como patrimônio cultural imaterial por qual instituição?',
    'opcoes' => [
        'A' => 'ONU Mulheres',
        'B' => 'Organização Mundial do Turismo',
        'C' => 'UNESCO',
        'D' => 'Banco Mundial',
    ],
    'correta' => 'C',
],

12 => [
    'categoria' => 'nordeste',
    'nivel' => 'dificil',
    'pergunta' => 'Qual característica é marcante no repente nordestino?',
    'opcoes' => [
        'A' => 'Improvisação de versos, muitas vezes acompanhada por viola',
        'B' => 'Apresentação exclusiva de música eletrônica',
        'C' => 'Dança realizada somente em silêncio',
        'D' => 'Uso obrigatório de instrumentos de sopro sinfônicos',
    ],
    'correta' => 'A',
],

13 => [
    'categoria' => 'nordeste',
    'nivel' => 'dificil',
    'pergunta' => 'O Teatro de Mamulengo é uma tradição popular especialmente conhecida em qual estado nordestino?',
    'opcoes' => [
        'A' => 'Bahia',
        'B' => 'Pernambuco',
        'C' => 'Maranhão',
        'D' => 'Sergipe',
    ],
    'correta' => 'B',
],

14 => [
    'categoria' => 'nordeste',
    'nivel' => 'dificil',
    'pergunta' => 'Qual manifestação cultural alagoana é conhecida por seus grupos de dançadores e personagens que celebram tradições populares?',
    'opcoes' => [
        'A' => 'Fandango caiçara',
        'B' => 'Boi de mamão',
        'C' => 'Cavalhada de Pirenópolis',
        'D' => 'Guerreiro',
    ],
    'correta' => 'D',
],

15 => [
    'categoria' => 'nordeste',
    'nivel' => 'dificil',
    'pergunta' => 'O repente, o cordel e as cantorias de viola são importantes para a cultura nordestina porque:',
    'opcoes' => [
        'A' => 'Preservam e compartilham histórias, saberes e expressões poéticas',
        'B' => 'São manifestações exclusivamente estrangeiras',
        'C' => 'Substituem todas as festas populares da região',
        'D' => 'Não possuem relação com a tradição oral',
    ],
    'correta' => 'A',
],
16 => [
    'categoria' => 'norte',
    'nivel' => 'facil',
    'pergunta' => 'Qual festival realizado em Parintins, no Amazonas, é conhecido pela disputa entre dois bois?',
    'opcoes' => [
        'A' => 'Festival de Inverno',
        'B' => 'Festival de Parintins',
        'C' => 'Festa do Divino',
        'D' => 'Oktoberfest',
    ],
    'correta' => 'B',
],

17 => [
    'categoria' => 'norte',
    'nivel' => 'facil',
    'pergunta' => 'Qual dança tradicional é bastante conhecida no Pará?',
    'opcoes' => [
        'A' => 'Carimbó',
        'B' => 'Chula',
        'C' => 'Catira',
        'D' => 'Fandango gaúcho',
    ],
    'correta' => 'A',
],

18 => [
    'categoria' => 'norte',
    'nivel' => 'facil',
    'pergunta' => 'Qual rio é um dos mais importantes da Região Norte e atravessa a Floresta Amazônica?',
    'opcoes' => [
        'A' => 'Rio Paraná',
        'B' => 'Rio São Francisco',
        'C' => 'Rio Amazonas',
        'D' => 'Rio Tietê',
    ],
    'correta' => 'C',
],

19 => [
    'categoria' => 'norte',
    'nivel' => 'facil',
    'pergunta' => 'Qual alimento é muito utilizado na culinária amazônica?',
    'opcoes' => [
        'A' => 'Pinhão',
        'B' => 'Mandioca',
        'C' => 'Trigo para quibe',
        'D' => 'Batata inglesa como ingrediente principal de todos os pratos',
    ],
    'correta' => 'B',
],

20 => [
    'categoria' => 'norte',
    'nivel' => 'facil',
    'pergunta' => 'Qual celebração religiosa tradicional acontece em Belém do Pará?',
    'opcoes' => [
        'A' => 'Círio de Nazaré',
        'B' => 'Festa da Uva',
        'C' => 'Festa do Peão',
        'D' => 'Lavagem do Bonfim',
    ],
    'correta' => 'A',
],
21 => [
    'categoria' => 'norte',
    'nivel' => 'medio',
    'pergunta' => 'No Festival de Parintins, quais são os dois bois que disputam a apresentação?',
    'opcoes' => [
        'A' => 'Boi Dourado e Boi Prateado',
        'B' => 'Boi Garantido e Boi Caprichoso',
        'C' => 'Boi do Norte e Boi do Sul',
        'D' => 'Boi Branco e Boi Preto',
    ],
    'correta' => 'B',
],

22 => [
    'categoria' => 'norte',
    'nivel' => 'medio',
    'pergunta' => 'Qual prato típico da culinária paraense é preparado com tucupi, jambu e camarão?',
    'opcoes' => [
        'A' => 'Barreado',
        'B' => 'Arroz carreteiro',
        'C' => 'Tacacá',
        'D' => 'Feijoada',
    ],
    'correta' => 'C',
],

23 => [
    'categoria' => 'norte',
    'nivel' => 'medio',
    'pergunta' => 'O artesanato marajoara é conhecido principalmente por:',
    'opcoes' => [
        'A' => 'Cerâmicas com desenhos e padrões característicos',
        'B' => 'Tecidos industriais produzidos em massa',
        'C' => 'Esculturas exclusivamente de mármore',
        'D' => 'Objetos feitos apenas de vidro',
    ],
    'correta' => 'A',
],

24 => [
    'categoria' => 'norte',
    'nivel' => 'medio',
    'pergunta' => 'Qual estado brasileiro tem como capital a cidade de Rio Branco?',
    'opcoes' => [
        'A' => 'Rondônia',
        'B' => 'Amapá',
        'C' => 'Roraima',
        'D' => 'Acre',
    ],
    'correta' => 'D',
],

25 => [
    'categoria' => 'norte',
    'nivel' => 'medio',
    'pergunta' => 'A música e a dança do carimbó apresentam influências culturais principalmente:',
    'opcoes' => [
        'A' => 'Indígenas, africanas e europeias',
        'B' => 'Somente asiáticas',
        'C' => 'Exclusivamente norte-americanas',
        'D' => 'Apenas da cultura clássica europeia',
    ],
    'correta' => 'A',
],
26 => [
    'categoria' => 'norte',
    'nivel' => 'dificil',
    'pergunta' => 'O jambu, ingrediente usado em pratos amazônicos, é conhecido por provocar qual sensação?',
    'opcoes' => [
        'A' => 'Sensação de frio intenso',
        'B' => 'Leve dormência ou formigamento na boca',
        'C' => 'Sabor exclusivamente doce',
        'D' => 'Aumento da salinidade dos alimentos',
    ],
    'correta' => 'B',
],

27 => [
    'categoria' => 'norte',
    'nivel' => 'dificil',
    'pergunta' => 'A Ilha de Marajó está localizada principalmente na foz de qual rio?',
    'opcoes' => [
        'A' => 'Rio Paraná',
        'B' => 'Rio Doce',
        'C' => 'Rio Amazonas',
        'D' => 'Rio Paraíba do Sul',
    ],
    'correta' => 'C',
],

28 => [
    'categoria' => 'norte',
    'nivel' => 'dificil',
    'pergunta' => 'Qual característica cultural é marcante nas apresentações do Festival de Parintins?',
    'opcoes' => [
        'A' => 'Encenações que valorizam lendas, histórias e elementos da cultura amazônica',
        'B' => 'Competições de música exclusivamente clássica',
        'C' => 'Apresentações sem música ou dança',
        'D' => 'Desfiles que representam apenas culturas europeias',
    ],
    'correta' => 'A',
],
29 => [
    'categoria' => 'norte',
    'nivel' => 'dificil',
    'pergunta' => 'Qual material natural é tradicionalmente utilizado na produção de muitos objetos do artesanato amazônico?',
    'opcoes' => [
        'A' => 'Plástico industrial como único material',
        'B' => 'Fibras, sementes e materiais vegetais',
        'C' => 'Somente aço inoxidável',
        'D' => 'Concreto e cimento',
    ],
    'correta' => 'B',
],
30 => [
    'categoria' => 'norte',
    'nivel' => 'dificil',
    'pergunta' => 'Por que os conhecimentos tradicionais de comunidades amazônicas são importantes para a cultura regional?',
    'opcoes' => [
        'A' => 'Porque eliminam a diversidade cultural',
        'B' => 'Porque são iguais em todas as comunidades',
        'C' => 'Porque substituem todas as práticas atuais',
        'D' => 'Porque preservam saberes, práticas e relações com o território',
    ],
    'correta' => 'D',
],
       
        31 => [
            'categoria' => 'centro-oeste',
            'nivel' => 'facil',
            'pergunta' => 'Qual é a capital do Brasil, localizada na região Centro-Oeste?',
            'opcoes' => [
                'A' => 'Goiânia',
                'B' => 'Brasília',
                'C' => 'Campo Grande',
                'D' => 'Cuiabá',
            ],
            'correta' => 'B',
        ],

        32 => [
            'categoria' => 'centro-oeste',
            'nivel' => 'facil',
            'pergunta' => 'Qual bioma ocupa grande parte da região Centro-Oeste?',
            'opcoes' => [
                'A' => 'Caatinga',
                'B' => 'Pampa',
                'C' => 'Cerrado',
                'D' => 'Mata de Araucárias',
            ],
            'correta' => 'C',
        ],

        33 => [
            'categoria' => 'centro-oeste',
            'nivel' => 'facil',
            'pergunta' => 'Qual estado faz parte da região Centro-Oeste?',
            'opcoes' => [
                'A' => 'Mato Grosso',
                'B' => 'Pernambuco',
                'C' => 'Paraná',
                'D' => 'Espírito Santo',
            ],
            'correta' => 'A',
        ],

        34 => [
            'categoria' => 'centro-oeste',
            'nivel' => 'facil',
            'pergunta' => 'Qual prato típico de Goiás é feito com arroz e pequi?',
            'opcoes' => [
                'A' => 'Arroz carreteiro',
                'B' => 'Arroz de cuxá',
                'C' => 'Baião de dois',
                'D' => 'Arroz com pequi',
            ],
            'correta' => 'D',
        ],

        35 => [
            'categoria' => 'centro-oeste',
            'nivel' => 'facil',
            'pergunta' => 'Qual festa religiosa é muito conhecida em Pirenópolis, Goiás?',
            'opcoes' => [
                'A' => 'Círio de Nazaré',
                'B' => 'Festa do Divino Espírito Santo',
                'C' => 'Lavagem do Bonfim',
                'D' => 'Festa de Iemanjá',
            ],
            'correta' => 'B',
        ],

        

        36 => [
            'categoria' => 'centro-oeste',
            'nivel' => 'medio',
            'pergunta' => 'Qual manifestação cultural de Goiás é conhecida por suas cavalhadas?',
            'opcoes' => [
                'A' => 'Congada de Catalão',
                'B' => 'Festival de Parintins',
                'C' => 'Cavalhadas de Pirenópolis',
                'D' => 'Festa do Boi-Bumbá',
            ],
            'correta' => 'C',
        ],

        37 => [
            'categoria' => 'centro-oeste',
            'nivel' => 'medio',
            'pergunta' => 'O Pantanal é conhecido principalmente por qual característica?',
            'opcoes' => [
                'A' => 'Planície com períodos de inundação e grande biodiversidade',
                'B' => 'Deserto com pouca chuva',
                'C' => 'Floresta de clima polar',
                'D' => 'Região formada apenas por montanhas',
            ],
            'correta' => 'A',
        ],

        38 => [
            'categoria' => 'centro-oeste',
            'nivel' => 'medio',
            'pergunta' => 'Qual instrumento é tradicionalmente associado à música sertaneja?',
            'opcoes' => [
                'A' => 'Berimbau',
                'B' => 'Atabaque',
                'C' => 'Marimba',
                'D' => 'Viola caipira',
            ],
            'correta' => 'D',
        ],

        39 => [
            'categoria' => 'centro-oeste',
            'nivel' => 'medio',
            'pergunta' => 'Qual cidade é conhecida como uma importante referência da cultura pantaneira em Mato Grosso do Sul?',
            'opcoes' => [
                'A' => 'Olinda',
                'B' => 'Corumbá',
                'C' => 'Belém',
                'D' => 'Vitória',
            ],
            'correta' => 'B',
        ],

        40 => [
            'categoria' => 'centro-oeste',
            'nivel' => 'medio',
            'pergunta' => 'O pequi é um fruto bastante associado à culinária de qual estado?',
            'opcoes' => [
                'A' => 'Amazonas',
                'B' => 'Santa Catarina',
                'C' => 'Goiás',
                'D' => 'Rio Grande do Sul',
            ],
            'correta' => 'C',
        ],

       

        41 => [
            'categoria' => 'centro-oeste',
            'nivel' => 'dificil',
            'pergunta' => 'A viola de cocho é um instrumento tradicional associado principalmente a quais áreas culturais?',
            'opcoes' => [
                'A' => 'Mato Grosso e Mato Grosso do Sul',
                'B' => 'Apenas ao litoral do Nordeste',
                'C' => 'Somente à região Sul',
                'D' => 'Apenas ao interior de São Paulo',
            ],
            'correta' => 'A',
        ],

        42 => [
            'categoria' => 'centro-oeste',
            'nivel' => 'dificil',
            'pergunta' => 'Qual manifestação cultural do Centro-Oeste envolve cantos, danças e devoção a santos, sendo muito presente em comunidades de Goiás?',
            'opcoes' => [
                'A' => 'Maracatu rural',
                'B' => 'Carimbó',
                'C' => 'Fandango caiçara',
                'D' => 'Folia de Reis',
            ],
            'correta' => 'D',
        ],

        43 => [
            'categoria' => 'centro-oeste',
            'nivel' => 'dificil',
            'pergunta' => 'A cultura pantaneira foi formada por influências de diferentes grupos. Qual alternativa apresenta uma combinação importante dessas influências?',
            'opcoes' => [
                'A' => 'Somente povos europeus',
                'B' => 'Povos indígenas, comunidades locais e influências de áreas vizinhas',
                'C' => 'Apenas comunidades do litoral',
                'D' => 'Exclusivamente imigrantes asiáticos',
            ],
            'correta' => 'B',
        ],

        44 => [
            'categoria' => 'centro-oeste',
            'nivel' => 'dificil',
            'pergunta' => 'Qual característica da culinária tradicional de Mato Grosso está relacionada à presença de rios na região?',
            'opcoes' => [
                'A' => 'Uso exclusivo de frutos do mar oceânicos',
                'B' => 'Ausência de pratos com pescado',
                'C' => 'Presença de peixes de água doce em pratos regionais',
                'D' => 'Predomínio de alimentos típicos de regiões polares',
            ],
            'correta' => 'C',
        ],

        45 => [
            'categoria' => 'centro-oeste',
            'nivel' => 'dificil',
            'pergunta' => 'Por que o Cerrado é importante para a identidade cultural de comunidades do Centro-Oeste?',
            'opcoes' => [
                'A' => 'Porque não possui recursos naturais utilizados pelas comunidades',
                'B' => 'Porque sua vegetação é igual em todo o território brasileiro',
                'C' => 'Porque suas paisagens impedem atividades tradicionais',
                'D' => 'Porque fornece alimentos, plantas e recursos ligados a práticas e saberes locais',
            ],
            'correta' => 'D',
        ],
    
        46 => [
            'categoria' => 'sudeste',
            'nivel' => 'facil',
            'pergunta' => 'Qual manifestação cultural é muito conhecida no Carnaval do Rio de Janeiro?',
            'opcoes' => [
                'A' => 'Desfile das escolas de samba',
                'B' => 'Cavalhadas',
                'C' => 'Boi de mamão',
                'D' => 'Festa do Divino',
            ],
            'correta' => 'A',
        ],

        47 => [
            'categoria' => 'sudeste',
            'nivel' => 'facil',
            'pergunta' => 'Qual estado pertence à região Sudeste?',
            'opcoes' => [
                'A' => 'Bahia',
                'B' => 'Minas Gerais',
                'C' => 'Pará',
                'D' => 'Mato Grosso',
            ],
            'correta' => 'B',
        ],

        48 => [
            'categoria' => 'sudeste',
            'nivel' => 'facil',
            'pergunta' => 'Qual alimento é tradicionalmente associado à culinária mineira?',
            'opcoes' => [
                'A' => 'Tacacá',
                'B' => 'Acarajé',
                'C' => 'Pão de queijo',
                'D' => 'Cuca alemã',
            ],
            'correta' => 'C',
        ],

        49 => [
            'categoria' => 'sudeste',
            'nivel' => 'facil',
            'pergunta' => 'Qual cidade é conhecida por suas praias e pelo Carnaval?',
            'opcoes' => [
                'A' => 'Brasília',
                'B' => 'Manaus',
                'C' => 'Goiânia',
                'D' => 'Rio de Janeiro',
            ],
            'correta' => 'D',
        ],

        50 => [
            'categoria' => 'sudeste',
            'nivel' => 'facil',
            'pergunta' => 'O samba é uma manifestação cultural muito presente em qual estado?',
            'opcoes' => [
                'A' => 'Rio de Janeiro',
                'B' => 'Acre',
                'C' => 'Tocantins',
                'D' => 'Rondônia',
            ],
            'correta' => 'A',
        ],

        
        51 => [
            'categoria' => 'sudeste',
            'nivel' => 'medio',
            'pergunta' => 'Qual manifestação cultural de Minas Gerais reúne música, dança e devoção religiosa?',
            'opcoes' => [
                'A' => 'Carimbó',
                'B' => 'Congado',
                'C' => 'Boi-bumbá',
                'D' => 'Fandango caiçara',
            ],
            'correta' => 'B',
        ],

        52 => [
            'categoria' => 'sudeste',
            'nivel' => 'medio',
            'pergunta' => 'Qual estilo musical brasileiro tem forte relação histórica com a cidade de São Paulo e com a imigração italiana?',
            'opcoes' => [
                'A' => 'Lambada',
                'B' => 'Choro',
                'C' => 'Música caipira',
                'D' => 'Música popular urbana, como a tradição da canção paulistana',
            ],
            'correta' => 'D',
        ],

        53 => [
            'categoria' => 'sudeste',
            'nivel' => 'medio',
            'pergunta' => 'Qual festa tradicional de Paraty, no Rio de Janeiro, é conhecida por sua relação com a literatura?',
            'opcoes' => [
                'A' => 'Festa Literária Internacional de Paraty (FLIP)',
                'B' => 'Festival de Parintins',
                'C' => 'Festa do Peão de Barretos',
                'D' => 'Círio de Nazaré',
            ],
            'correta' => 'A',
        ],

        54 => [
            'categoria' => 'sudeste',
            'nivel' => 'medio',
            'pergunta' => 'Qual tradição cultural do Espírito Santo é conhecida pela confecção de panelas de barro?',
            'opcoes' => [
                'A' => 'Cerâmica marajoara',
                'B' => 'Artesanato de renda renascença',
                'C' => 'Panelas de barro de Goiabeiras',
                'D' => 'Produção de viola de cocho',
            ],
            'correta' => 'C',
        ],

        55 => [
            'categoria' => 'sudeste',
            'nivel' => 'medio',
            'pergunta' => 'Qual manifestação cultural afro-brasileira está presente em comunidades de diferentes estados do Sudeste?',
            'opcoes' => [
                'A' => 'Somente o boi-bumbá',
                'B' => 'Congado e outras celebrações de matriz africana',
                'C' => 'Apenas o fandango gaúcho',
                'D' => 'Somente o carimbó',
            ],
            'correta' => 'B',
        ],

        
        56 => [
            'categoria' => 'sudeste',
            'nivel' => 'dificil',
            'pergunta' => 'Qual é uma característica importante da formação cultural da região Sudeste?',
            'opcoes' => [
                'A' => 'A presença de apenas uma origem cultural',
                'B' => 'A ausência de influências migratórias',
                'C' => 'A diversidade de influências indígenas, africanas, europeias e de migrações internas',
                'D' => 'A inexistência de tradições regionais',
            ],
            'correta' => 'C',
        ],

        57 => [
            'categoria' => 'sudeste',
            'nivel' => 'dificil',
            'pergunta' => 'O Vale do Paraíba possui importância histórica para qual atividade econômica que influenciou a cultura regional?',
            'opcoes' => [
                'A' => 'Produção de café',
                'B' => 'Extração de borracha amazônica',
                'C' => 'Cultivo de erva-mate em larga escala',
                'D' => 'Pesca de bacalhau',
            ],
            'correta' => 'A',
        ],

        58 => [
            'categoria' => 'sudeste',
            'nivel' => 'dificil',
            'pergunta' => 'Qual manifestação cultural de origem afro-brasileira é reconhecida como patrimônio cultural e praticada em comunidades do Sudeste?',
            'opcoes' => [
                'A' => 'Somente o frevo',
                'B' => 'Apenas o maracatu rural',
                'C' => 'Somente o carimbó',
                'D' => 'Jongo',
            ],
            'correta' => 'D',
        ],

        59 => [
            'categoria' => 'sudeste',
            'nivel' => 'dificil',
            'pergunta' => 'A cidade de Ouro Preto é especialmente reconhecida por qual aspecto de seu patrimônio cultural?',
            'opcoes' => [
                'A' => 'Arquitetura modernista de Brasília',
                'B' => 'Conjunto arquitetônico e artístico do período colonial',
                'C' => 'Tradições de pesca amazônica',
                'D' => 'Construções típicas de comunidades pantaneiras',
            ],
            'correta' => 'B',
        ],

        60 => [
            'categoria' => 'sudeste',
            'nivel' => 'dificil',
            'pergunta' => 'Por que as manifestações culturais urbanas são importantes para a identidade do Sudeste?',
            'opcoes' => [
                'A' => 'Porque substituem todas as culturas tradicionais',
                'B' => 'Porque existem apenas nas grandes capitais',
                'C' => 'Porque expressam experiências, histórias e identidades de diferentes grupos sociais',
                'D' => 'Porque não sofrem influência de outras regiões',
            ],
            'correta' => 'C',
        ],

        
        61 => [
            'categoria' => 'sul',
            'nivel' => 'facil',
            'pergunta' => 'Qual estado faz parte da região Sul?',
            'opcoes' => [
                'A' => 'Maranhão',
                'B' => 'Paraná',
                'C' => 'Bahia',
                'D' => 'Amazonas',
            ],
            'correta' => 'B',
        ],

        62 => [
            'categoria' => 'sul',
            'nivel' => 'facil',
            'pergunta' => 'Qual bebida é tradicionalmente associada à cultura gaúcha?',
            'opcoes' => [
                'A' => 'Tacacá',
                'B' => 'Caldo de cana',
                'C' => 'Chimarrão',
                'D' => 'Açaí',
            ],
            'correta' => 'C',
        ],

        63 => [
            'categoria' => 'sul',
            'nivel' => 'facil',
            'pergunta' => 'Qual dança tradicional é muito conhecida no Rio Grande do Sul?',
            'opcoes' => [
                'A' => 'Chula',
                'B' => 'Frevo',
                'C' => 'Carimbó',
                'D' => 'Samba de roda',
            ],
            'correta' => 'A',
        ],

        64 => [
            'categoria' => 'sul',
            'nivel' => 'facil',
            'pergunta' => 'Qual festa é tradicionalmente celebrada em Blumenau, Santa Catarina?',
            'opcoes' => [
                'A' => 'Círio de Nazaré',
                'B' => 'Festa do Divino de Pirenópolis',
                'C' => 'Festival de Parintins',
                'D' => 'Oktoberfest',
            ],
            'correta' => 'D',
        ],

        65 => [
            'categoria' => 'sul',
            'nivel' => 'facil',
            'pergunta' => 'Qual alimento é muito associado à culinária do Sul do Brasil?',
            'opcoes' => [
                'A' => 'Acarajé',
                'B' => 'Churrasco',
                'C' => 'Tacacá',
                'D' => 'Arroz de cuxá',
            ],
            'correta' => 'B',
        ],

        
        66 => [
            'categoria' => 'sul',
            'nivel' => 'medio',
            'pergunta' => 'O fandango caiçara é uma manifestação cultural tradicional de comunidades de qual ambiente?',
            'opcoes' => [
                'A' => 'Desértico',
                'B' => 'Pantaneiro',
                'C' => 'Litorâneo',
                'D' => 'Polar',
            ],
            'correta' => 'C',
        ],

        67 => [
            'categoria' => 'sul',
            'nivel' => 'medio',
            'pergunta' => 'Qual influência cultural é marcante em algumas festas e tradições de Santa Catarina e do Rio Grande do Sul?',
            'opcoes' => [
                'A' => 'Influências de comunidades de imigração alemã e italiana',
                'B' => 'Somente influências amazônicas',
                'C' => 'Exclusivamente influências do Caribe',
                'D' => 'Apenas tradições do sertão nordestino',
            ],
            'correta' => 'A',
        ],

        68 => [
            'categoria' => 'sul',
            'nivel' => 'medio',
            'pergunta' => 'Qual instrumento é bastante associado à música tradicional gaúcha?',
            'opcoes' => [
                'A' => 'Berimbau',
                'B' => 'Atabaque',
                'C' => 'Maracas',
                'D' => 'Gaita (acordeão)',
            ],
            'correta' => 'D',
        ],

        69 => [
            'categoria' => 'sul',
            'nivel' => 'medio',
            'pergunta' => 'Qual manifestação cultural do Paraná reúne música, dança e tradições de comunidades caiçaras?',
            'opcoes' => [
                'A' => 'Bumba meu boi',
                'B' => 'Fandango caiçara',
                'C' => 'Congado mineiro',
                'D' => 'Cavalhadas goianas',
            ],
            'correta' => 'B',
        ],

        70 => [
            'categoria' => 'sul',
            'nivel' => 'medio',
            'pergunta' => 'Qual é uma característica do tradicionalismo gaúcho?',
            'opcoes' => [
                'A' => 'Valorizar exclusivamente culturas estrangeiras',
                'B' => 'Eliminar todas as tradições rurais',
                'C' => 'Preservar e celebrar costumes, vestimentas, música e danças regionais',
                'D' => 'Não possuir relação com a história local',
            ],
            'correta' => 'C',
        ],

        

        71 => [
            'categoria' => 'sul',
            'nivel' => 'dificil',
            'pergunta' => 'O fandango caiçara foi reconhecido como patrimônio cultural brasileiro. A que tipo de patrimônio ele está relacionado?',
            'opcoes' => [
                'A' => 'Patrimônio cultural imaterial',
                'B' => 'Patrimônio natural exclusivamente',
                'C' => 'Patrimônio industrial moderno',
                'D' => 'Patrimônio arqueológico de origem romana',
            ],
            'correta' => 'A',
        ],

        72 => [
            'categoria' => 'sul',
            'nivel' => 'dificil',
            'pergunta' => 'Qual fator contribuiu para a diversidade cultural da região Sul?',
            'opcoes' => [
                'A' => 'A ausência de povos indígenas',
                'B' => 'A inexistência de migrações',
                'C' => 'A presença de apenas uma comunidade cultural',
                'D' => 'A combinação de povos indígenas, africanos, europeus e migrações internas',
            ],
            'correta' => 'D',
        ],

        73 => [
            'categoria' => 'sul',
            'nivel' => 'dificil',
            'pergunta' => 'A cultura dos povos Guarani está presente historicamente em quais áreas do Sul do Brasil?',
            'opcoes' => [
                'A' => 'Somente em áreas urbanas do litoral paulista',
                'B' => 'Em diferentes territórios do Paraná, Santa Catarina e Rio Grande do Sul',
                'C' => 'Apenas no estado do Amazonas',
                'D' => 'Somente no sertão de Pernambuco',
            ],
            'correta' => 'B',
        ],

        74 => [
            'categoria' => 'sul',
            'nivel' => 'dificil',
            'pergunta' => 'Por que a culinária do Sul apresenta diferenças entre áreas rurais, urbanas e litorâneas?',
            'opcoes' => [
                'A' => 'Porque todas as comunidades utilizam exatamente os mesmos ingredientes',
                'B' => 'Porque a culinária não possui relação com o ambiente',
                'C' => 'Porque os ingredientes, os modos de vida e as influências culturais variam entre as comunidades',
                'D' => 'Porque as tradições alimentares não mudam ao longo do tempo',
            ],
            'correta' => 'C',
        ],

        75 => [
            'categoria' => 'sul',
            'nivel' => 'dificil',
            'pergunta' => 'Qual alternativa explica melhor a importância das tradições regionais para a identidade cultural do Sul?',
            'opcoes' => [
                'A' => 'Elas preservam memórias e conhecimentos, mas também podem se transformar com o tempo',
                'B' => 'Elas permanecem sempre iguais e não recebem novas influências',
                'C' => 'Elas representam todas as pessoas da região da mesma maneira',
                'D' => 'Elas não possuem relação com a história das comunidades',
            ],
            'correta' => 'A',
        ],

        

        76 => [
            'categoria' => 'indigenas',
            'nivel' => 'facil',
            'pergunta' => 'Quantos povos indígenas diferentes existem no Brasil, aproximadamente, segundo dados do Censo 2022?',
            'opcoes' => [
                'A' => 'Menos de 10',
                'B' => 'Cerca de 50',
                'C' => 'Mais de 300',
                'D' => 'Exatamente 2',
            ],
            'correta' => 'C',
        ],

        77 => [
            'categoria' => 'indigenas',
            'nivel' => 'facil',
            'pergunta' => 'Qual alternativa representa uma língua indígena falada no Brasil?',
            'opcoes' => [
                'A' => 'Guarani',
                'B' => 'Latim clássico',
                'C' => 'Russo',
                'D' => 'Alemão',
            ],
            'correta' => 'A',
        ],

        78 => [
            'categoria' => 'indigenas',
            'nivel' => 'facil',
            'pergunta' => 'Qual alimento tem origem indígena e é muito importante na alimentação brasileira?',
            'opcoes' => [
                'A' => 'Trigo para pão francês',
                'B' => 'Mandioca',
                'C' => 'Azeitona',
                'D' => 'Uva europeia',
            ],
            'correta' => 'B',
        ],

        79 => [
            'categoria' => 'indigenas',
            'nivel' => 'facil',
            'pergunta' => 'Qual é uma forma importante de transmissão de conhecimentos em muitos povos indígenas?',
            'opcoes' => [
                'A' => 'Somente por livros impressos',
                'B' => 'Apenas por redes sociais',
                'C' => 'Exclusivamente por documentos oficiais',
                'D' => 'Por meio da oralidade, da prática e da convivência entre gerações',
            ],
            'correta' => 'D',
        ],

        80 => [
            'categoria' => 'indigenas',
            'nivel' => 'facil',
            'pergunta' => 'Qual afirmação sobre os povos indígenas do Brasil está correta?',
            'opcoes' => [
                'A' => 'Todos possuem a mesma língua e os mesmos costumes',
                'B' => 'Todos vivem apenas em florestas',
                'C' => 'Existem muitos povos, com línguas, histórias e culturas diversas',
                'D' => 'Nenhum povo indígena vive em cidades',
            ],
            'correta' => 'C',
        ],

    

        81 => [
            'categoria' => 'indigenas',
            'nivel' => 'medio',
            'pergunta' => 'Por que é importante utilizar o nome específico de cada povo indígena quando ele é conhecido?',
            'opcoes' => [
                'A' => 'Porque reconhece a identidade e a diversidade de cada povo',
                'B' => 'Porque todos os povos possuem o mesmo nome',
                'C' => 'Porque elimina as diferenças culturais',
                'D' => 'Porque os nomes dos povos não têm importância',
            ],
            'correta' => 'A',
        ],

        82 => [
            'categoria' => 'indigenas',
            'nivel' => 'medio',
            'pergunta' => 'O que significa dizer que um conhecimento indígena é transmitido entre gerações?',
            'opcoes' => [
                'A' => 'Que ele desaparece após ser aprendido',
                'B' => 'Que ele é compartilhado e ensinado ao longo do tempo dentro das comunidades',
                'C' => 'Que ele só pode ser aprendido em universidades',
                'D' => 'Que ele não pode ser praticado atualmente',
            ],
            'correta' => 'B',
        ],

        83 => [
            'categoria' => 'indigenas',
            'nivel' => 'medio',
            'pergunta' => 'Qual é uma contribuição de conhecimentos indígenas para a relação entre sociedade e natureza?',
            'opcoes' => [
                'A' => 'A ideia de que todos os ambientes devem ser destruídos',
                'B' => 'A proibição de conhecer plantas e animais',
                'C' => 'Conhecimentos sobre plantas, manejo ambiental e uso de recursos locais',
                'D' => 'A ausência de práticas relacionadas ao ambiente',
            ],
            'correta' => 'C',
        ],

        84 => [
            'categoria' => 'indigenas',
            'nivel' => 'medio',
            'pergunta' => 'Qual alternativa apresenta um exemplo de presença indígena na sociedade brasileira atual?',
            'opcoes' => [
                'A' => 'Apenas registros em livros antigos',
                'B' => 'Somente objetos expostos em museus',
                'C' => 'A inexistência de indígenas nas cidades',
                'D' => 'Povos indígenas atuando na educação, arte, política e diferentes profissões',
            ],
            'correta' => 'D',
        ],

        85 => [
            'categoria' => 'indigenas',
            'nivel' => 'medio',
            'pergunta' => 'Por que a demarcação e a proteção dos territórios indígenas são importantes?',
            'opcoes' => [
                'A' => 'Porque ajudam a garantir direitos, modos de vida e a continuidade cultural dos povos',
                'B' => 'Porque impedem qualquer manifestação cultural',
                'C' => 'Porque todos os povos precisam viver da mesma maneira',
                'D' => 'Porque os territórios não possuem relação com a cultura',
            ],
            'correta' => 'A',
        ],

       
        86 => [
            'categoria' => 'indigenas',
            'nivel' => 'dificil',
            'pergunta' => 'Por que não é correto tratar todos os povos indígenas como se formassem uma única cultura?',
            'opcoes' => [
                'A' => 'Porque todos vivem em países diferentes',
                'B' => 'Porque existem muitos povos com línguas, histórias, organizações e tradições próprias',
                'C' => 'Porque nenhum povo possui cultura',
                'D' => 'Porque as culturas indígenas não existem atualmente',
            ],
            'correta' => 'B',
        ],

        87 => [
            'categoria' => 'indigenas',
            'nivel' => 'dificil',
            'pergunta' => 'O que caracteriza a diversidade linguística indígena no Brasil?',
            'opcoes' => [
                'A' => 'A existência de uma única língua indígena',
                'B' => 'O uso exclusivo do português por todos os povos',
                'C' => 'A presença de diferentes línguas e famílias linguísticas',
                'D' => 'A ausência de línguas indígenas faladas atualmente',
            ],
            'correta' => 'C',
        ],

        88 => [
            'categoria' => 'indigenas',
            'nivel' => 'dificil',
            'pergunta' => 'Qual é uma atitude adequada ao estudar ou apresentar uma manifestação cultural indígena?',
            'opcoes' => [
                'A' => 'Respeitar o contexto, a comunidade e os significados da manifestação',
                'B' => 'Retirar a manifestação de seu contexto e tratá-la como fantasia',
                'C' => 'Afirmar que todos os povos praticam a mesma tradição',
                'D' => 'Ignorar a participação dos próprios povos na explicação de sua cultura',
            ],
            'correta' => 'A',
        ],

        89 => [
            'categoria' => 'indigenas',
            'nivel' => 'dificil',
            'pergunta' => 'Como a arte indígena pode contribuir para a preservação e renovação cultural?',
            'opcoes' => [
                'A' => 'Somente repetindo formas antigas sem nenhuma mudança',
                'B' => 'Impedindo que artistas indígenas expressem suas experiências atuais',
                'C' => 'Eliminando as diferenças entre os povos',
                'D' => 'Expressando memórias, identidades, conhecimentos e também questões contemporâneas',
            ],
            'correta' => 'D',
        ],

        90 => [
            'categoria' => 'indigenas',
            'nivel' => 'dificil',
            'pergunta' => 'Qual afirmação melhor reconhece o papel dos povos indígenas na formação cultural do Brasil?',
            'opcoes' => [
                'A' => 'Sua influência ocorreu apenas no passado e não existe atualmente',
                'B' => 'Seus conhecimentos, línguas e práticas contribuíram e continuam contribuindo para a sociedade brasileira',
                'C' => 'Sua contribuição se limita a uma única região',
                'D' => 'Suas culturas não influenciaram a alimentação ou os conhecimentos brasileiros',
            ],
          
            'correta' => 'B',
        ],
    ];
}


public function index(): void
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . url('user/login'));
        exit;
    }

    $this->render('users/index', [
        'title' => 'Usuários',
        'users' => User::all(),
        'csrf' => $this->csrfToken(),
    ]);
}


public function show(string $id = ''): void  
{  
    $user = User::find((int) $id);  

    if (!$user) {  
        http_response_code(404);  
        exit('Usuário não encontrado');  
    }  

    $this->render('users/index', [  
        'title' => 'Usuário',  
        'users' => [$user],  
    ]);  
}  


public function login(): void
{
    $this->render('users/login', [
        'title' => 'Login',
        'errors' => [],
        'old' => [],
        'csrf' => $this->csrfToken(),
    ]);
}
public function create(): void
{
    $this->render('users/form', [
        'title' => 'Cadastrar usuário',
        'errors' => [],
        'old' => [],
        'csrf' => $this->csrfToken(),
    ]);
}
public function logar(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Método não permitido');
    }

    $this->checkCsrf();

    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $errors = [];

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Digite um e-mail válido.';
    }

    if ($senha === '') {
        $errors['senha'] = 'Digite sua senha.';
    }

    if (!empty($errors)) {
        http_response_code(422);

        $this->render('users/login', [
            'title' => 'Login',
            'errors' => $errors,
            'old' => ['email' => $email],
            'csrf' => $this->csrfToken(),
        ]);

        return;
    }

    $usuario = User::logar($email, $senha);

if ($usuario !== null) {
    session_regenerate_id(true);

    $_SESSION['user_id'] = $usuario['id'];
    $_SESSION['user_email'] = $email;
    $_SESSION['user_role'] = $usuario['role'];

    if ($usuario['role'] === 'admin') {
        header('Location: ' . url('admin/dashboard'));
        exit;
    }

    header('Location: ' . url('user/home'));
    exit;
}

    http_response_code(422);

    $this->render('users/login', [
        'title' => 'Login',
        'errors' => [
            'email' => 'E-mail ou senha incorretos.'
        ],
        'old' => ['email' => $email],
        'csrf' => $this->csrfToken(),
    ]);
}

public function store(): void  
{  
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {  
        http_response_code(405);  
        exit('Método não permitido');  
    }  

    $this->checkCsrf();  

    $senha = $_POST['senha'] ?? '';

if (strlen($senha) < 8) {
    exit('A senha deve ter pelo menos 8 caracteres.');
}

$senhaHash = password_hash($senha, PASSWORD_DEFAULT);
    $input = [  
        'name' => trim($_POST['name'] ?? ''),  
        'last_name' => trim($_POST['last_name'] ?? ''),  
        'email' => trim($_POST['email'] ?? ''),  
        'cpf' => trim($_POST['cpf'] ?? ''),  
        'birth_date' => trim($_POST['birth_date'] ?? ''),  
    ];  

    $errors = (new UserValidator())->validate($input);  

    if (!$errors && User::emailExists($input['email'])) {  
        $errors['email'] = 'Este e-mail já está cadastrado.';  
    }  

    if (!$errors && User::cpfExists($input['cpf'])) {  
        $errors['cpf'] = 'Este CPF já está cadastrado.';  
    }  

    if ($errors) {  
        http_response_code(422);  

        $this->render('users/form', [  
            'title' => 'Novo usuário',  
            'errors' => $errors,  
            'old' => $input,  
            'csrf' => $this->csrfToken(),  
        ]);  

        return;  
    }  

   $id = User::create(  
        $input['name'],  
        $input['last_name'],  
        $input['email'],  
        $input['cpf'],  
        $input['birth_date'] ,
        $senhaHash
    );  

    session_regenerate_id(true);

$_SESSION['user_id'] = $id;

    header('Location: ' . url('user/index'));  

    exit;  
}  

public function edit(string $id = ''): void
{
    $user = User::find((int) $id);

    if (!$user) {
        http_response_code(404);
        exit('Usuário não encontrado');
    }

    $this->render('users/form', [
        'title' => 'Editar usuário',
        'user' => $user,
        'old' => $user,
        'errors' => [],
        'csrf' => $this->csrfToken(),
    ]);
}

public function update(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Método não permitido');
    }

    $this->checkCsrf();

    $id = (int) ($_POST['id'] ?? 0);

    User::update(
        $id,
        trim($_POST['name'] ?? ''),
        trim($_POST['last_name'] ?? ''),
        trim($_POST['email'] ?? ''),
        trim($_POST['cpf'] ?? ''),
        trim($_POST['birth_date'] ?? '')
    );

header('Location: ' . url('user/login'));
exit;
}

public function delete(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Método não permitido');
    }

    $this->checkCsrf();

    $id = (int) ($_POST['id'] ?? 0);

    User::delete($id);

    header('Location: ' . url('user/index'));
    exit;
}

private function csrfToken(): string  
{  
    session_status() === PHP_SESSION_NONE && session_start();  

    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));  
}  

private function checkCsrf(): void  
{  
    session_status() === PHP_SESSION_NONE && session_start();  

    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {  
        http_response_code(403);  
        exit('Token inválido');  
    }  
}  
protected function render(string $view, array $data = []): void
{
    $base = __DIR__ . '/../Views/';

    $viewFile = $base . $view . '.php';
    $layoutFile = $base . 'layouts/main.php';

    if (!file_exists($viewFile)) {
        http_response_code(404);
        exit('Visualização não encontrada: ' . $viewFile);
    }

    if (!file_exists($layoutFile)) {
        http_response_code(500);
        exit('Arquivo de layout não encontrado: ' . $layoutFile);
    }

    $renderFile = static function (
        string $__file,
        array $__data
    ): string {
        extract($__data, EXTR_SKIP);
        ob_start();
        require $__file;
        return ob_get_clean();
    };

    $content = $renderFile($viewFile, $data);

    $vars = $data + ['content' => $content];

    echo $renderFile($layoutFile, $vars);
} protected function mensagem(string $texto): string
{
    return "Quiz Diversidade: " . $texto;
}
public function migrarPerguntas(): void
{
    // Somente administrador pode executar
    if (
        !isset($_SESSION['user_id']) ||
        ($_SESSION['user_role'] ?? '') !== 'admin'
    ) {
        http_response_code(403);
        exit('Acesso negado.');
    }

    $pdo = \App\Models\Database::connect();

    // Impede cadastrar tudo novamente
    $totalPerguntas = (int) $pdo
        ->query('SELECT COUNT(*) FROM pergunta')
        ->fetchColumn();

    $totalAlternativas = (int) $pdo
        ->query('SELECT COUNT(*) FROM alternativa')
        ->fetchColumn();

    if ($totalPerguntas > 0 || $totalAlternativas > 0) {
        exit('O cadastro foi interrompido: já existem registros no banco.');
    }

    $nomesCategorias = [
        'nordeste' => 'Nordeste',
        'norte' => 'Norte',
        'centro-oeste' => 'Centro-Oeste',
        'sudeste' => 'Sudeste',
        'sul' => 'Sul',
        'indigenas' => 'Indígenas',
    ];

    try {
        $pdo->beginTransaction();

        $buscarCategoria = $pdo->prepare(
            'SELECT id_categoria FROM categoria WHERE nome = ? LIMIT 1'
        );

        $inserirPergunta = $pdo->prepare(
            'INSERT INTO pergunta
            (enunciado, dificuldade, resposta_correta, id_categoria)
            VALUES (?, ?, ?, ?)'
        );

        $inserirAlternativa = $pdo->prepare(
            'INSERT INTO alternativa
            (texto, letra, correta, id_pergunta)
            VALUES (?, ?, ?, ?)'
        );

        $quantidadePerguntas = 0;
        $quantidadeAlternativas = 0;

        foreach ($this->perguntas() as $item) {
            $nomeCategoria = $nomesCategorias[$item['categoria']] ?? null;

            if ($nomeCategoria === null) {
                throw new \RuntimeException('Categoria não encontrada.');
            }

            $buscarCategoria->execute([$nomeCategoria]);
            $idCategoria = $buscarCategoria->fetchColumn();

            if (!$idCategoria) {
                throw new \RuntimeException(
                    'A categoria ' . $nomeCategoria . ' não existe no banco.'
                );
            }

            $inserirPergunta->execute([
                $item['pergunta'],
                $item['nivel'],
                $item['correta'],
                (int) $idCategoria
            ]);

            $idPergunta = (int) $pdo->lastInsertId();

            $quantidadePerguntas++;

            foreach ($item['opcoes'] as $letra => $texto) {
                $inserirAlternativa->execute([
                    $texto,
                    $letra,
                    $letra === $item['correta'] ? 1 : 0,
                    $idPergunta
                ]);

                $quantidadeAlternativas++;
            }
        }

        $pdo->commit();

        echo 'Cadastro realizado com sucesso!<br>';
        echo 'Perguntas cadastradas: ' . $quantidadePerguntas . '<br>';
        echo 'Alternativas cadastradas: ' . $quantidadeAlternativas;

    } catch (\Throwable $erro) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        exit('Erro na migração: ' . $erro->getMessage());
    }
}
  }