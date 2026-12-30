<?php

// Importação da biblioteca de funções
require_once __DIR__ . "/Biblioteca.php";

// Valores iniciais
$resultado = 0;
$numero = "";
$erro = "";

// Verificar se o formulário foi submetido
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Obter e validar o número introduzido
    $numero = is_string($_POST["txt"] ?? null)
        ? trim($_POST["txt"])
        : "";

    if (filter_var($numero, FILTER_VALIDATE_INT) !== false) {

        // Calcular o dobro através da biblioteca
        $resultado = Dobro((int) $numero);

    } else {

        $erro = "Introduza um número inteiro válido.";
    }
}

?>

<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TechStore - Formulário PHP</title>

    <!-- Estilo geral do projeto -->
    <link rel="stylesheet" href="../estilos.css?v=2">

    <style>

        /* Painel principal da calculadora */
        .calculadora {
            max-width: 550px;
            margin: 35px auto;
            padding: 30px;
            background: #101114;
            border: 1px solid #35363c;
            border-radius: 18px;
        }

        .calculadora h2 {
            color: #6ee7b7;
            text-align: center;
        }

        /* Campo de introdução do número */
        .campo {
            margin: 25px 0;
        }

        .campo label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .campo input {
            width: 100%;
            padding: 15px;
            background: #25262b;
            color: #f5f5f5;
            border: 1px solid #35363c;
            border-radius: 10px;
            font-size: 18px;
            text-align: center;
        }

        /* Organização dos botões */
        .acoes-form {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .btn-calcular,
        .btn-limpar {
            flex: 1;
            padding: 14px;
            border: none;
            border-radius: 10px;
            text-align: center;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-calcular {
            background: #6ee7b7;
            color: #101114;
        }

        .btn-limpar {
            background: #2e293b;
            color: #c4b5fd;
        }

        .btn-calcular:hover {
            background: #a7f3d0;
        }

        .btn-limpar:hover {
            background: #c4b5fd;
            color: #101114;
        }

        /* Painel do resultado */
        .resultado-dobro {
            margin-top: 25px;
            padding: 20px;
            background: #1d1e23;
            border: 1px solid #35363c;
            border-radius: 12px;
            text-align: center;
        }

        .valor-dobro {
            color: #6ee7b7;
            font-size: 42px;
            font-weight: bold;
        }

        /* Mensagem de erro */
        .erro-form {
            background: #3a2024;
            color: #fca5a5;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
        }

    </style>
</head>

<body>

    <div id="container">

        <h1>Formulários em PHP</h1>

        <!-- Menu de navegação -->
        <nav>
            <a href="../index.html">Voltar ao MeuSiteTI</a>
            <a href="Alfa.php">Introdução ao PHP</a>
            <a href="Bravo.php">Fundamentos PHP</a>
            <a href="Charlie.php">Arrays PHP</a>
            <a href="Delta.php">Operações PHP</a>
            <a href="Eco.php">Arrays Associativos</a>
            <a href="Form.php" aria-current="page">Formulário PHP</a>
        </nav>

        <p class="texto">
            Exercício de processamento de formulários através
            do método POST e reutilização de funções em PHP.
        </p>

        <!-- Calculadora do dobro -->
        <section class="calculadora">

            <h2>Calculadora do Dobro</h2>

            <form action="Form.php" method="post">

                <div class="campo">

                    <label for="txt">Introduza um número inteiro</label>

                    <input type="number"
                           name="txt"
                           id="txt"
                           step="1"
                           placeholder="Exemplo: 25"
                           value="<?= htmlspecialchars($numero) ?>"
                           required>

                </div>

                <div class="acoes-form">

                    <button type="submit"
                            name="submit"
                            class="btn-calcular">
                        Calcular dobro
                    </button>

                    <a href="Form.php" class="btn-limpar">
                        Limpar
                    </a>

                </div>

            </form>

            <!-- Apresentação de erros ou resultados -->
            <?php if ($erro !== ""): ?>

                <p class="erro-form" role="alert">
                    <?= htmlspecialchars($erro) ?>
                </p>

            <?php else: ?>

                <div class="resultado-dobro">

                    <p>Resultado</p>

                    <div class="valor-dobro">
                        <?= $resultado ?>
                    </div>

                </div>

            <?php endif; ?>

        </section>

    </div>

</body>

</html>