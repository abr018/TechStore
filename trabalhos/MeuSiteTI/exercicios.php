
<?php
session_start();

// Inicializar as variáveis da sessão
if (!isset($_SESSION["soma"])) {
    $_SESSION["soma"] = 0;
    $_SESSION["terminado"] = false;
}

// Processar o formulário
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["reiniciar"])) {

        $_SESSION["soma"] = 0;
        $_SESSION["terminado"] = false;
        $_SESSION["mensagem"] = "Exercício reiniciado!";

    } else {

        $numero = filter_input(INPUT_POST, "numero", FILTER_VALIDATE_INT);

        if ($_SESSION["terminado"]) {

            $_SESSION["mensagem"] = "O exercício já terminou.";

        } elseif ($numero === false || $numero === null) {

            $_SESSION["mensagem"] = "Introduza um número inteiro válido.";

        } elseif ($numero == -1) {

            $_SESSION["terminado"] = true;
            $_SESSION["mensagem"] = "Exercício terminado!";

        } elseif ($numero >= 0) {

            $_SESSION["soma"] += $numero;
            $_SESSION["mensagem"] = "Número adicionado com sucesso!";

        } else {

            $_SESSION["mensagem"] = "Introduza um número positivo ou -1.";
        }
    }

    // Evitar repetir o envio ao atualizar a página
    header("Location: exercicios.php");
    exit;
}

$mensagem = $_SESSION["mensagem"] ?? "";
unset($_SESSION["mensagem"]);
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercícios PHP</title>
   <link rel="stylesheet" href="estilos.css?v=2">
</head>

<body>

    <div id="container">

        <h1>Exercícios PHP</h1>

        <nav>
            <a href="index.html">Início</a>
            <a href="tecnologias.html">Tecnologias</a>
            <a href="multimedia.html">Multimédia</a>
            <a href="Nov14.html">Exercícios JavaScript</a>
            <a href="Form.html">Formulário</a>
            <a href="Arrays.html">Arrays JavaScript</a>
            <a href="nov21.html">Jogo dos Dados</a>
            <a href="exercicios.php">Exercícios PHP</a>
        </nav>

        <h2>Exercício 4 - Soma de números positivos</h2>

        <p>Introduza números positivos. Utilize -1 para terminar.</p>

        <form method="POST" action="exercicios.php">

            <label for="numero">Introduza um número:</label>

            <input type="number" id="numero" name="numero" required
                <?php if ($_SESSION["terminado"]) echo "disabled"; ?>>

            <button type="submit"
                <?php if ($_SESSION["terminado"]) echo "disabled"; ?>>
                Enviar
            </button>

        </form>

        <hr>

        <p><?php echo $mensagem; ?></p>

        <h3>
            <?php
            if ($_SESSION["terminado"]) {
                echo "Soma final: ";
            } else {
                echo "Soma atual: ";
            }

            echo $_SESSION["soma"];
            ?>
        </h3>

        <form method="POST" action="exercicios.php">

            <button type="submit" name="reiniciar">
                Reiniciar
            </button>

        </form>

    </div>

</body>
</html>
