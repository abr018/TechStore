<?php

// Texto original do exercício
$str = "The rain in SPAIN falls23 main345ly on the plains.";

// Expressão regular para encontrar números
$pattern = "/\d+/i";

// Processar o texto enviado pelo formulário
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST["texto"]) && is_string($_POST["texto"])) {
        $str = $_POST["texto"];
    }
}

// Procurar todas as ocorrências
$total = preg_match_all($pattern, $str, $ocorrencias);

?>

<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TechStore - Expressões Regulares</title>

    <!-- Estilo geral do projeto -->
    <link rel="stylesheet" href="../estilos.css?v=2">

    <style>

        /* Painel principal */
        .regex-painel {
            background: #101114;
            border: 1px solid #35363c;
            border-radius: 15px;
            padding: 30px;
            margin-top: 25px;
        }

        /* Campo de texto */
        textarea {
            width: 100%;
            min-height: 120px;
            background: #25262b;
            color: #f5f5f5;
            border: 1px solid #35363c;
            border-radius: 10px;
            padding: 15px;
            font-size: 16px;
            resize: vertical;
            margin: 12px 0;
        }

        /* Expressão regular */
        .expressao {
            background: #25262b;
            color: #c4b5fd;
            border-radius: 10px;
            padding: 20px;
            font-size: 22px;
            font-family: monospace;
        }

        /* Botões do formulário */
        .regex-acoes {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 15px;
        }

        .btn-analisar,
        .btn-limpar {
            padding: 14px 22px;
            border: none;
            border-radius: 10px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-analisar {
            background: #6ee7b7;
            color: #101114;
        }

        .btn-limpar {
            background: #2e293b;
            color: #c4b5fd;
        }

        .btn-analisar:hover {
            background: #a7f3d0;
        }

        .btn-limpar:hover {
            background: #c4b5fd;
            color: #101114;
        }

        /* Contador de ocorrências */
        .total-ocorrencias {
            color: #6ee7b7;
            font-size: 25px;
            font-weight: bold;
            margin: 25px 0;
        }

        /* Organização dos resultados */
        .ocorrencias {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .numero-encontrado {
            background: #17362e;
            color: #6ee7b7;
            padding: 15px 25px;
            border-radius: 10px;
            font-size: 22px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        /* Informação técnica */
        details {
            margin-top: 25px;
            background: #1d1e23;
            border: 1px solid #35363c;
            border-radius: 10px;
            padding: 20px;
        }

        summary {
            color: #c4b5fd;
            cursor: pointer;
            font-weight: bold;
        }

        pre {
            background: #25262b;
            color: #c4b5fd;
            padding: 20px;
            border-radius: 10px;
            overflow-x: auto;
        }

    </style>
</head>

<body>

    <div id="container">

        <h1>Expressões Regulares em PHP</h1>

        <!-- Menu de navegação -->
        <nav>
            <a href="../index.html">Voltar ao MeuSiteTI</a>
            <a href="Alfa.php">Introdução ao PHP</a>
            <a href="Bravo.php">Fundamentos PHP</a>
            <a href="Charlie.php">Arrays PHP</a>
            <a href="Delta.php">Operações PHP</a>
            <a href="Eco.php">Arrays Associativos</a>
            <a href="Form.php">Formulário PHP</a>
            <a href="Jogo.php">POO PHP</a>
            <a href="RegExpr.php" aria-current="page">Regex</a>
        </nav>

        <p class="texto">
            Exercício de pesquisa de padrões num texto através
            da função preg_match_all() em PHP.
        </p>

        <section class="regex-painel">

            <h2>Analisador de texto</h2>

            <!-- Expressão regular utilizada -->
            <p>Expressão regular:</p>

            <div class="expressao">
                <?= htmlspecialchars($pattern) ?>
            </div>

            <p>
                Identifica uma ou mais ocorrências consecutivas
                de algarismos.
            </p>

            <!-- Formulário de análise -->
            <form action="RegExpr.php" method="post">

                <label for="texto">Texto a analisar:</label>

                <textarea id="texto"
                          name="texto"
                          required><?= htmlspecialchars($str) ?></textarea>

                <div class="regex-acoes">

                    <button type="submit" class="btn-analisar">
                        Analisar texto
                    </button>

                    <a href="RegExpr.php" class="btn-limpar">
                        Restaurar exemplo
                    </a>

                </div>

            </form>

            <!-- Número de correspondências -->
            <div class="total-ocorrencias">
                Total de ocorrências: <?= $total ?>
            </div>

            <h2>Números encontrados</h2>

            <div class="ocorrencias">

                <?php if ($total > 0): ?>

                    <?php foreach ($ocorrencias[0] as $numero): ?>

                        <div class="numero-encontrado">
                            <?= htmlspecialchars($numero) ?>
                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p>Não foram encontrados números.</p>

                <?php endif; ?>

            </div>

            <!-- Resultado técnico original -->
            <details>

                <summary>Consultar resultado do var_dump()</summary>

                <pre><?php var_dump($ocorrencias); ?></pre>

            </details>

        </section>

    </div>

</body>

</html>