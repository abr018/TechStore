<?php

// Importação da biblioteca de funções
require_once __DIR__ . "/Biblioteca.php";

// Array original
$x = [12, 11, 3, 4, 5, 16];

// Guardar o resultado de cada operação
$operacoes = [];

$operacoes["Array original"] = $x;

// Adicionar um elemento
$x[] = 33;
$operacoes["Adicionar elemento"] = $x;

// Alterar um elemento
$x[1] = 33;
$operacoes["Alterar elemento"] = $x;

// Remover um elemento
unset($x[1]);
$operacoes["Remover elemento"] = $x;

// Elevar os elementos ao quadrado
$y = array_map(fn($e) => $e ** 2, $x);
$operacoes["Array Map - Quadrados"] = $y;

// Filtrar números pares
$y = array_filter($x, fn($a) => $a % 2 == 0);
$operacoes["Array Filter - Pares"] = $y;

// Inserir um elemento
array_splice($x, 552, 0, [45]);
$operacoes["Array Splice - Inserção"] = $x;

// Ordenar por ordem crescente
usort($x, fn($a, $b) => $a <=> $b);
$operacoes["Usort - Ordenação"] = $x;

// Somar os elementos com valor inicial de 1000
$soma = array_reduce(
    $x,
    fn($ac, $e) => $ac + $e,
    1000
);

?>

<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TechStore - Operações com Arrays</title>

    <!-- Estilo geral do projeto -->
    <link rel="stylesheet" href="../estilos.css?v=2">

    <style>

        /* Organização dos exercícios em grelha */
        .operacoes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 25px;
        }

        /* Cartão individual */
        .operacao-card {
            background: #101114;
            border: 1px solid #35363c;
            border-radius: 15px;
            padding: 25px;
            min-width: 0;
            transition: border-color 0.3s;
        }

        /* Destaque ao passar o rato */
        .operacao-card:hover {
            border-color: #6ee7b7;
        }

        /* Títulos das operações */
        .operacao-card h2 {
            color: #6ee7b7;
            font-size: 22px;
            margin-top: 0;
        }

        /* Apresentação dos arrays */
        pre {
            background: #25262b;
            color: #c4b5fd;
            border-radius: 10px;
            padding: 20px;
            overflow-x: auto;
        }

        /* Resultado da soma */
        .resultado-final {
            background: #101114;
            border: 1px solid #6ee7b7;
            border-radius: 15px;
            padding: 30px;
            margin-top: 30px;
            text-align: center;
        }

        .resultado-final h2 {
            color: #f5f5f5;
            margin-top: 0;
        }

        .valor-final {
            color: #6ee7b7;
            font-size: 42px;
            font-weight: bold;
        }

        /* Adaptação a telemóveis */
        @media (max-width: 600px) {
            .operacoes-grid {
                grid-template-columns: 1fr;
            }
        }

    </style>
</head>

<body>

    <div id="container">

        <h1>Operações Avançadas com Arrays</h1>

        <!-- Menu de navegação -->
        <nav>
            <a href="../index.html">Voltar ao MeuSiteTI</a>
            <a href="Alfa.php">Introdução ao PHP</a>
            <a href="Bravo.php">Fundamentos PHP</a>
            <a href="Charlie.php">Arrays PHP</a>
            <a href="Delta.php" aria-current="page">Operações PHP</a>
        </nav>

        <p class="texto">
            Exercício de manipulação, transformação, filtragem,
            ordenação e redução de arrays em PHP.
        </p>

        <!-- Apresentação automática das operações -->
        <div class="operacoes-grid">

            <?php foreach ($operacoes as $titulo => $array): ?>

                <section class="operacao-card">

                    <h2><?= htmlspecialchars($titulo) ?></h2>

                    <?php mostra($array); ?>

                    <p>Total de elementos: <?= count($array) ?></p>

                </section>

            <?php endforeach; ?>

        </div>

        <!-- Resultado da operação array_reduce -->
        <section class="resultado-final">

            <h2>Array Reduce - Soma final</h2>

            <p>Valor inicial do acumulador: 1000</p>

            <p>Soma dos elementos: <?= array_sum($x) ?></p>

            <div class="valor-final">
                <?= $soma ?>
            </div>

        </section>

    </div>

</body>

</html>