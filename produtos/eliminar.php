<?php

// Iniciar a sessão e estabelecer ligação à base de dados
session_start();
require_once __DIR__ . '/../config/conexao.php';

// Gerar um token de segurança
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Validar o ID do produto recebido pelo URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Redirecionar se o ID for inválido
if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}

// Consultar o produto na base de dados
$stmt = $pdo->prepare(
    "SELECT * FROM produtos WHERE id_produto = :id"
);

$stmt->execute(['id' => $id]);
$produto = $stmt->fetch(PDO::FETCH_ASSOC);

// Verificar se o produto existe
if (!$produto) {
    header('Location: index.php');
    exit;
}

$erro = '';

// Processar a confirmação da eliminação
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    // Validar o token de segurança
    if (!is_string($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)) {

        $erro = 'Pedido inválido. Tenta novamente.';

    } else {

        try {

            // Eliminar o produto da base de dados
            $stmt = $pdo->prepare(
                "DELETE FROM produtos WHERE id_produto = :id"
            );

            $stmt->execute(['id' => $id]);

            // Eliminar a imagem após remover o registo
            if ($stmt->rowCount() > 0) {

                $imagem = $produto['imagem'] ?? '';

                // Validar o nome da imagem
                if (preg_match(
                    '/^[a-f0-9]{32}\.(jpg|png|webp)$/D',
                    $imagem
                )) {

                    $caminho = __DIR__ . '/../uploads/' . $imagem;

                    if (is_file($caminho)) {
                        if (!unlink($caminho)) {
                            error_log('Não foi possível eliminar a imagem.');
                        }
                    }
                }
            }

            // Regressar à lista de produtos
            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            $erro = 'Não foi possível eliminar o produto.';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>TechStore - Eliminar Produto</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <!-- Cabeçalho -->
    <header>
        <h1>TechStore</h1>
        <p>Gestão de Produtos</p>
    </header>

    <main class="container">

        <!-- Formulário de confirmação -->
        <section class="formulario">

            <h2>Eliminar Produto</h2>

            <?php if ($erro): ?>
                <p class="mensagem-erro">
                    <?= htmlspecialchars($erro) ?>
                </p>
            <?php endif; ?>

            <p>
                Tens a certeza de que pretendes eliminar
                o produto
                <strong>
                    <?= htmlspecialchars($produto['nome']) ?>
                </strong>?
            </p>

            <p class="aviso-eliminar">
                Esta operação não pode ser revertida.
            </p>

            <!-- Confirmar ou cancelar a eliminação -->
            <form method="POST">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                <button type="submit" class="btn-eliminar">
                    Confirmar eliminação
                </button>

                <a href="index.php" class="btn-voltar">
                    Cancelar
                </a>

            </form>

        </section>

    </main>

    <!-- Rodapé -->
    <footer>
        <p>TechStore | José ZAZA | ISTEC 2026/2027</p>
    </footer>

</body>
</html>