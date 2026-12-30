<?php

// Lista dos exercícios realizados nas aulas
$exercicios = [

    [
        "titulo" => "Introdução ao PHP",
        "descricao" => "Declaração de variáveis e conteúdo dinâmico.",
        "ficheiro" => "Alfa.php",
        "icone" => "PHP"
    ],

    [
        "titulo" => "Fundamentos de PHP",
        "descricao" => "Tipos de dados, constantes, funções e ficheiros.",
        "ficheiro" => "Bravo.php",
        "icone" => "01"
    ],

    [
        "titulo" => "Manipulação de Arrays",
        "descricao" => "Arrays numéricos, associativos e multidimensionais.",
        "ficheiro" => "Charlie.php",
        "icone" => "[ ]"
    ],

    [
        "titulo" => "Operações Avançadas",
        "descricao" => "Map, filter, reduce, splice e ordenação.",
        "ficheiro" => "Delta.php",
        "icone" => "ƒ"
    ],

    [
        "titulo" => "Arrays Associativos",
        "descricao" => "Manipulação de propriedades e listas de alunos.",
        "ficheiro" => "Eco.php",
        "icone" => "{ }"
    ],

    [
        "titulo" => "Formulários PHP",
        "descricao" => "Processamento de dados com POST e validação.",
        "ficheiro" => "Form.php",
        "icone" => "×2"
    ],

    [
        "titulo" => "Programação Orientada a Objetos",
        "descricao" => "Classes, herança, eventos e callbacks.",
        "ficheiro" => "Jogo.php",
        "icone" => "⚄"
    ],

    [
        "titulo" => "Expressões Regulares",
        "descricao" => "Pesquisa e identificação de padrões num texto.",
        "ficheiro" => "RegExpr.php",
        "icone" => ".*"
    ]

];

?>

<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TechStore - Sábados Simpáticos</title>

    <!-- Estilo geral do projeto -->
    <link rel="stylesheet" href="../estilos.css?v=2">

    <style>

        /* Organização dos exercícios em grelha */
        .exercicios-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        /* Cartão individual */
        .exercicio-card {
            background: #101114;
            border: 1px solid #35363c;
            border-radius: 16px;
            padding: 25px;
            display: flex;
            flex-direction: column;
            transition: 0.3s;
        }

        /* Animação ao passar o rato */
        .exercicio-card:hover {
            transform: translateY(-5px);
            border-color: #6ee7b7;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
        }

        /* Símbolo do exercício */
        .exercicio-icone {
            width: 65px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #17362e;
            color: #6ee7b7;
            font-size: 24px;
            font-weight: bold;
            border-radius: 12px;
        }

        /* Títulos e descrições */
        .exercicio-card h2 {
            font-size: 21px;
            color: #f5f5f5;
        }

        .exercicio-card p {
            color: #a1a1aa;
            line-height: 1.6;
            flex: 1;
        }

        /* Botão de acesso ao exercício */
        .btn-abrir {
            display: block;
            padding: 12px;
            margin-top: 15px;
            background: #2e293b;
            color: #c4b5fd;
            border-radius: 10px;
            text-decoration: none;
            text-align: center;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn-abrir:hover {
            background: #c4b5fd;
            color: #101114;
        }

        /* Contador de exercícios */
        .total-exercicios {
            color: #6ee7b7;
            font-size: 18px;
            font-weight: bold;
        }

        /* Rodapé */
        .rodape {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #35363c;
            text-align: center;
            color: #a1a1aa;
            font-size: 14px;
        }

        /* Acessibilidade das animações */
        @media (prefers-reduced-motion: reduce) {
            .exercicio-card,
            .btn-abrir {
                transition: none;
            }

            .exercicio-card:hover {
                transform: none;
            }
        }

    </style>
</head>

<body>

    <div id="container">

        <h1>Sábados Simpáticos</h1>

        <!-- Menu de navegação -->
        <nav>
            <a href="../index.html">Voltar ao MeuSiteTI</a>
            <a href="../../../index.php">TechStore</a>
        </nav>

        <h2>Exercícios de Programação PHP</h2>

        <p class="texto">
            Coleção de exercícios práticos desenvolvidos
            ao longo das aulas de programação.
        </p>

        <p class="total-exercicios">
            <?= count($exercicios) ?> exercícios disponíveis
        </p>

        <!-- Geração automática dos cartões -->
        <div class="exercicios-grid">

            <?php foreach ($exercicios as $exercicio): ?>

                <section class="exercicio-card">

                    <div class="exercicio-icone">
                        <?= htmlspecialchars($exercicio["icone"]) ?>
                    </div>

                    <h2>
                        <?= htmlspecialchars($exercicio["titulo"]) ?>
                    </h2>

                    <p>
                        <?= htmlspecialchars($exercicio["descricao"]) ?>
                    </p>

                    <a class="btn-abrir"
                       href="<?= htmlspecialchars($exercicio["ficheiro"]) ?>">
                        Abrir exercício →
                    </a>

                </section>

            <?php endforeach; ?>

        </div>

        <!-- Rodapé académico -->
        <footer class="rodape">
            TechStore | José ZAZA | ISTEC 2026/2027
        </footer>

    </div>

</body>

</html>