<?php
// Variável com o conteúdo da aula
$texto = "Aula 1";
?>

<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TechStore - Introdução ao PHP</title>

    <!-- Estilo geral do MeuSiteTI -->
    <link rel="stylesheet" href="../estilos.css?v=2">
</head>

<body>

    <div id="container">

        <h1>Introdução ao PHP</h1>

        <!-- Menu de navegação -->
        <nav>
            <a href="../index.html">Voltar ao MeuSiteTI</a>
        </nav>

        <h2><?php echo htmlspecialchars($texto ?? ""); ?></h2>

        <p class="texto">
            Primeiro exercício de PHP, dedicado à declaração
            de variáveis e à apresentação de conteúdo dinâmico.
        </p>

        <!-- Demonstração do resultado -->
        <fieldset>

            <legend>Resultado da execução</legend>

            <p id="tv">
                <?php echo htmlspecialchars($texto ?? ""); ?>
            </p>

        </fieldset>

    </div>

</body>

</html>