<?php

// Importação da biblioteca de funções
require_once __DIR__ . "/Biblioteca.php";

// Array associativo original
$aluno = [
    "num" => 12,
    "nome" => "Ana",
    "turma" => "10A"
];

// Guardar os resultados das operações
$operacoes = [];

$operacoes["Aluno original"] = $aluno;

// Adicionar uma propriedade
$aluno["idade"] = 18;
$operacoes["Adicionar idade"] = $aluno;

// Alterar o nome
$aluno["nome"] = "Anita";
$operacoes["Alterar nome"] = $aluno;

// Remover uma propriedade
unset($aluno["turma"]);
$operacoes["Remover turma"] = $aluno;

// Obter apenas as chaves
$chaves = array_keys($aluno);
$operacoes["Array Keys - Chaves"] = $chaves;

// Obter apenas os valores
$valores = array_values($aluno);
$operacoes["Array Values - Valores"] = $valores;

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

// Guardar a lista original
$listas = [];

$listas["Lista original"] = $alunos;

// Adicionar um novo aluno
$novo = [
    "num" => 100,
    "nome" => "Zé Carioca",
    "turma" => "10C"
];

$alunos[] = $novo;

$listas["Após adicionar aluno"] = $alunos;

// Alterar o nome do segundo aluno
$alunos[1]["nome"] = "xxxx";

$listas["Após alterar aluno"] = $alunos;

?>

<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TechStore - Arrays Associativos</title>

    <!-- Estilo geral do projeto -->
    <link rel="stylesheet" href="../estilos.css?v=2">

    <style>

        /* Organização dos cartões */
        .eco-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 25px;
        }

        /* Cartão individual */
        .eco-card {
            background: #101114;
            border: 1px solid #35363c;
            border-radius: 15px;
            padding: 25px;
            min-width: 0;
            transition: border-color 0.3s;
        }

        .eco-card:hover {
            border-color: #6ee7b7;
        }

        /* Títulos dos cartões */
        .eco-card h2 {
            color: #6ee7b7;
            font-size: 22px;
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

        /* Organização das tabelas */
        .lista-card {
            background: #101114;
            border: 1px solid #35363c;
            border-radius: 15px;
            padding: 25px;
            margin-top: 20px;
            overflow-x: auto;
        }

        /* Contador de alunos */
        .contador {
            color: #6ee7b7;
            font-weight: bold;
        }

        /* Secção expansível */
        details {
            background: #101114;
            border: 1px solid #35363c;
            border-radius: 12px;
            padding: 20px;
            margin-top: 25px;
        }

        summary {
            color: #c4b5fd;
            cursor: pointer;
            font-weight: bold;
        }

        /* Adaptação a telemóveis */
        @media (max-width: 600px) {
            .eco-grid {
                grid-template-columns: 1fr;
            }
        }

    </style>
</head>

<body>

    <div id="container">

        <h1>Arrays Associativos em PHP</h1>

        <!-- Menu de navegação -->
        <nav>
            <a href="../index.html">Voltar ao MeuSiteTI</a>
            <a href="Alfa.php">Introdução ao PHP</a>
            <a href="Bravo.php">Fundamentos PHP</a>
            <a href="Charlie.php">Arrays PHP</a>
            <a href="Delta.php">Operações PHP</a>
            <a href="Eco.php" aria-current="page">Arrays Associativos</a>
        </nav>

        <p class="texto">
            Exercício de criação, alteração e remoção de propriedades
            em arrays associativos e multidimensionais.
        </p>

        <!-- Apresentação das operações -->
        <div class="eco-grid">

            <?php foreach ($operacoes as $titulo => $array): ?>

                <section class="eco-card">

                    <h2><?= htmlspecialchars($titulo) ?></h2>

                    <?php mostra($array); ?>

                </section>

            <?php endforeach; ?>

        </div>

        <!-- Apresentação das chaves e valores -->
        <section class="lista-card">

            <h2>Chaves e valores do aluno</h2>

            <table>

                <thead>
                    <tr>
                        <th>Chave</th>
                        <th>Valor</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($aluno as $k => $v): ?>

                        <tr>
                            <td><?= htmlspecialchars($k) ?></td>
                            <td><?= htmlspecialchars((string) $v) ?></td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </section>

        <!-- Listagem das diferentes etapas -->
        <h2>Manipulação da lista de alunos</h2>

        <?php foreach ($listas as $titulo => $lista): ?>

            <section class="lista-card">

                <h2><?= htmlspecialchars($titulo) ?></h2>

                <p class="contador">
                    Total de alunos: <?= count($lista) ?>
                </p>

                <table>

                    <thead>
                        <tr>
                            <th>Número</th>
                            <th>Nome</th>
                            <th>Turma</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($lista as $item): ?>

                            <tr>
                                <td><?= $item["num"] ?></td>

                                <td>
                                    <?= htmlspecialchars($item["nome"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($item["turma"]) ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </section>

        <?php endforeach; ?>

        <!-- Demonstração dos ciclos foreach encadeados -->
        <details>

            <summary>Consultar estrutura técnica dos alunos</summary>

            <?php foreach ($listas["Lista original"] as $item): ?>

                <pre><?php
                    foreach ($item as $k => $v) {
                        echo htmlspecialchars($k)
                            . " => "
                            . htmlspecialchars((string) $v)
                            . "\n";
                    }
                ?></pre>

            <?php endforeach; ?>

        </details>

    </div>

</body>

</html>