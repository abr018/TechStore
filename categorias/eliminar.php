<?php

// Iniciar a sessão
session_start();

// Importar a ligação à base de dados
require_once __DIR__ . '/../config/conexao.php';

$erro = "";

// Obter e validar o identificador da categoria
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: index.php");
    exit;
}

// Consultar a categoria selecionada
$sql = "SELECT * FROM categorias WHERE id_categoria = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);

$categoria = $stmt->fetch(PDO::FETCH_ASSOC);

// Verificar se a categoria existe
if (!$categoria) {
    header("Location: index.php");
    exit;
}

// Gerar um token de proteção
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Eliminar apenas após confirmação através de POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validar o token de proteção
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $erro = "Pedido inválido.";

    } else {

        try {
            // Preparar a instrução de eliminação
            $sql = "DELETE FROM categorias
                    WHERE id_categoria = :id";

            $stmt = $pdo->prepare($sql);

            // Eliminar apenas a categoria selecionada
            $stmt->execute([':id' => $id]);

            // Regressar à listagem
            header("Location: index.php");
            exit;

        } catch (PDOException $e) {

            // Impedir a eliminação de categorias associadas a produtos
            if (($e->errorInfo[1] ?? 0) == 1451) {
                $erro = "Não é possível eliminar esta categoria porque tem produtos associados.";
            } else {
                error_log($e->getMessage());
                $erro = "Não foi possível eliminar a categoria.";
            }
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

    <title>TechStore - Eliminar Categoria</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <!-- Cabeçalho -->
    <header>
        <h1>TechStore</h1>
        <p>Gestão de Categorias</p>
    </header>

    <main class="container">

        <!-- Janela de confirmação -->
        <section class="formulario">

            <h2>Eliminar Categoria</h2>

            <!-- Apresentar possíveis erros -->
            <?php if (!empty($erro)): ?>
                <div class="mensagem-erro" role="alert">
                    <?= htmlspecialchars($erro) ?>
                </div>
            <?php endif; ?>

            <p>
                Tens a certeza de que pretendes eliminar a categoria
                <strong>
                    <?= htmlspecialchars($categoria['nome']) ?>
                </strong>?
            </p>

            <p class="aviso-eliminar">
                Esta operação não pode ser revertida.
            </p>

            <!-- Formulário de confirmação -->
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

    <footer>
        <p>TechStore | José Abreu | ISTEC 2026/2027</p>
    </footer>

</body>
</html>