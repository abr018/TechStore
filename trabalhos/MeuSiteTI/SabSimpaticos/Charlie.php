<?php

// Importação da biblioteca de funções
require_once __DIR__ . "/Biblio.php";

// Array numérico
$x = [1, 2, 3, 4, 5];

// Array multidimensional de alunos
$alunos = [
    [
        "num" => 10,
        "nome" => "José",
        "turma" => "10A"
    ],
    [
        "num" => 11,
        "nome" => "Maria",
        "turma" => "10A"
    ],
    [
        "num" => 12,
        "nome" => "João",
        "turma" => "10B"
    ]
];

// Inserir um aluno numa posição específica
array_splice($alunos, 1, 0, [[
    "num" => 13,
    "nome" => "Ana",
    "turma" => "10B"
]]);

// Criar um novo aluno
$novoAluno = [
    "num" => 13,
    "nome" => "xxxx",
    "turma" => "10B"
];

// Adicionar o aluno ao final do array
$alunos[] = $novoAluno;

?>

<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TechStore - Arrays em PHP</title>

    <!-- Estilo geral do projeto -->
    <link rel="stylesheet" href="../estilos.css?v=2">

    <style>

        /* Organização dos cartões */
        .arrays-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 25px;
        }

        /* Cartão individual */
        .array-card {
            background: #101114;
            border: 1px solid #35363c;
            border-radius: 15px;
            padding: 25px;
            min-width: 0;
        }

        .array-card h2 {
            color: #6ee7b7;
            margin-top: 0;
        }

        /* Apresentação dos arrays */
        pre {
            background: #25262b;
            color: #c4b5fd;
            border-radius: 10px;
            padding: 18px;
            overflow-x: auto;
        }

        /* Contador de alunos */
        .contador {
            background: #101114;
            color: #6ee7b7;
            border: 1px solid #35363c;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            margin: 25px 0;
        }

        /* Adaptação da tabela */
        .tabela-responsiva {
            overflow-x: auto;
        }

        /* Informação técnica */
        details {
            margin-top: 25px;
            padding: 20px;
            background: #101114;
            border: 1px solid #35363c;
            border-radius: 12px;
        }

        summary {
            color: #c4b5fd;
            font-weight: bold;
            cursor: pointer;
        }

    </style>
</head>

<body>

    <div id="container">

        <h1>Manipulação de Arrays em PHP</h1>

        <!-- Menu de navegação -->
        <nav>
            <a href="../index.html">Voltar ao MeuSiteTI</a>
            <a href="Alfa.php">Introdução ao PHP</a>
            <a href="Bravo.php">Fundamentos PHP</a>
            <a href="Charlie.php" aria-current="page">Arrays PHP</a>
        </nav>

        <p class="texto">
            Exercício sobre arrays numéricos, associativos,
            multidimensionais e reutilização de funções.
        </p>

        <div class="arrays-grid">

            <!-- Array numérico -->
            <section class="array-card">

                <h2>Array numérico</h2>

                <?php $mostra($x); ?>

            </section>

            <!-- Operações realizadas -->
            <section class="array-card">

                <h2>Operações realizadas</h2>

                <ul>
                    <li>Criação de arrays associativos.</li>
                    <li>Inserção com array_splice().</li>
                    <li>Adição de elementos ao array.</li>
                    <li>Listagem através de foreach.</li>
                    <li>Reutilização da função da biblioteca.</li>
                </ul>

            </section>

        </div>

        <!-- Número total de alunos -->
        <div class="contador">
            Total de alunos: <?= count($alunos) ?>
        </div>

        <h2>Lista de alunos</h2>

        <!-- Tabela de resultados -->
        <div class="tabela-responsiva">

            <table>

                <thead>
                    <tr>
                        <th>Número</th>
                        <th>Nome</th>
                        <th>Turma</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($alunos as $item): ?>

                        <tr>
                            <td><?= $item["num"] ?></td>

                            <td><?= htmlspecialchars($item["nome"]) ?></td>

                            <td><?= htmlspecialchars($item["turma"]) ?></td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <!-- Demonstração técnica da função original -->
        <details>

            <summary>Consultar estrutura original dos arrays</summary>

            <?php

            foreach ($alunos as $item) {
                $mostra($item);
            }

            ?>

        </details>

    </div>

</body>

</html>