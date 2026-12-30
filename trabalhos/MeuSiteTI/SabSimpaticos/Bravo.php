<?php

// Constantes
const NL = "<br>";
define("LINHA", "--------------------");

// Diferentes tipos de dados
$valores = ["istec", 23, 3.4, false];

// Verificação de uma variável vazia
$x = "";

$isset = isset($x) ? "Está definida" : "Indefinida";
$empty = empty($x) ? "Está vazia" : "Tem valor";

// Manipulação de arrays
$array = [1, 2, 3, 4, 5];

$str = "21-23-1-4-7";
$y = explode("-", $str);

// Função anónima
$mostra = function ($array) {
    echo "<pre>";
    var_dump($array);
    echo "</pre>";
    echo "Total: " . count($array);
};

// Função de seta
$dobro = fn($a) => $a * 2;

// Leitura do ficheiro de texto
$caminho = __DIR__ . "/bravo.txt";
$conteudo = "Não foi possível ler o ficheiro.";
$tipoFicheiro = "Indisponível";

if (is_file($caminho) && is_readable($caminho)) {

    $ficheiro = fopen($caminho, "r");

    if ($ficheiro !== false) {

        $texto = file_get_contents($caminho);

        if ($texto !== false) {
            $conteudo = $texto;
        }

        fclose($ficheiro);

        $tipoFicheiro = gettype($ficheiro);
    }
}

?>

<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TechStore - Fundamentos PHP</title>

    <!-- Estilo geral do projeto -->
    <link rel="stylesheet" href="../estilos.css?v=2">

    <style>

        /* Organização dos exercícios em cartões */
        .exercicios-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 25px;
        }

        /* Cartão individual */
        .exercicio-card {
            background: #101114;
            border: 1px solid #35363c;
            border-radius: 15px;
            padding: 25px;
            min-width: 0;
            transition: 0.3s;
        }

        .exercicio-card:hover {
            border-color: #6ee7b7;
        }

        /* Títulos dos cartões */
        .exercicio-card h2 {
            color: #6ee7b7;
            margin-top: 0;
            font-size: 22px;
        }

        /* Apresentação dos resultados */
        pre {
            background: #25262b;
            color: #c4b5fd;
            border: 1px solid #35363c;
            border-radius: 10px;
            padding: 18px;
            overflow-x: auto;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .resultado {
            color: #6ee7b7;
            font-weight: bold;
        }

        /* Adaptação a telemóveis */
        @media (max-width: 600px) {
            .exercicios-grid {
                grid-template-columns: 1fr;
            }
        }

    </style>
</head>

<body>

    <div id="container">

        <h1>Fundamentos de PHP</h1>

        <!-- Menu de navegação -->
        <nav>
            <a href="../index.html">Voltar ao MeuSiteTI</a>
            <a href="Alfa.php">Introdução ao PHP</a>
            <a href="Bravo.php" aria-current="page">Fundamentos PHP</a>
        </nav>

        <p class="texto">
            Exercícios práticos sobre tipos de dados, arrays,
            funções e manipulação de ficheiros em PHP.
        </p>

        <div class="exercicios-grid">

            <!-- Tipos de dados -->
            <section class="exercicio-card">

                <h2>Tipos de dados</h2>

                <table>
                    <thead>
                        <tr>
                            <th>Valor</th>
                            <th>Tipo</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($valores as $valor): ?>

                            <tr>
                                <td>
                                    <?= htmlspecialchars(var_export($valor, true)) ?>
                                </td>

                                <td><?= gettype($valor) ?></td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>
                </table>

                <p>
                    O número 23 é numérico?

                    <span class="resultado">
                        <?= is_numeric(23) ? "Sim" : "Não" ?>
                    </span>
                </p>

            </section>

            <!-- Verificação de variáveis -->
            <section class="exercicio-card">

                <h2>Verificação de variáveis</h2>

                <p>Variável analisada: ""</p>

                <p>
                    isset():
                    <span class="resultado"><?= $isset ?></span>
                </p>

                <p>
                    empty():
                    <span class="resultado"><?= $empty ?></span>
                </p>

                <p>Tipo: <?= gettype($x) ?></p>

            </section>

            <!-- Manipulação de arrays -->
            <section class="exercicio-card">

                <h2>Manipulação de arrays</h2>

                <pre><?php print_r($array); ?></pre>

                <p>Resultado do implode():</p>

                <p class="resultado">
                    <?= implode("-", $array) ?>
                </p>

                <p>Tipo: <?= gettype($array) ?></p>

            </section>

            <!-- Função anónima e explode -->
            <section class="exercicio-card">

                <h2>Explode e função anónima</h2>

                <p>Texto original: <?= $str ?></p>

                <?php $mostra($y); ?>

                <p>Tipo da função: <?= gettype($mostra) ?></p>

            </section>

            <!-- Função de seta -->
            <section class="exercicio-card">

                <h2>Função de seta</h2>

                <pre>$dobro = fn($a) => $a * 2;</pre>

                <p>Calcular o dobro de 4:</p>

                <p class="resultado">
                    Resultado: <?= $dobro(4) ?>
                </p>

            </section>

            <!-- Leitura de ficheiros -->
            <section class="exercicio-card">

                <h2>Leitura de ficheiros</h2>

                <p>Ficheiro: bravo.txt</p>

                <pre><?= htmlspecialchars($conteudo) ?></pre>

                <p>
                    Tipo após fechar o ficheiro:
                    <?= htmlspecialchars($tipoFicheiro) ?>
                </p>

            </section>

        </div>

    </div>

</body>

</html>