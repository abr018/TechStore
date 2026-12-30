<?php

// Iniciar a sessão para proteger o formulário
session_start();

// Importar a ligação à base de dados
require_once __DIR__ . '/../config/conexao.php';

// Inicializar as variáveis
$erro = "";
$nome = "";
$descricao = "";

// Gerar um token de proteção do formulário
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Verificar se o formulário foi submetido
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Obter os dados introduzidos pelo utilizador
    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');

    // Validar o formulário
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $erro = "Pedido inválido.";

    } elseif (empty($nome)) {
        $erro = "O nome da categoria é obrigatório.";

    } elseif (mb_strlen($nome) > 100 || mb_strlen($descricao) > 255) {
        $erro = "Os campos excedem o limite de caracteres.";

    } else {

        try {
            // Preparar a instrução SQL de inserção
            $sql = "INSERT INTO categorias (nome, descricao)
                    VALUES (:nome, :descricao)";

            $stmt = $pdo->prepare($sql);

            // Executar a instrução com os dados do formulário
            $stmt->execute([
                ':nome' => $nome,
                ':descricao' => $descricao
            ]);

            // Regressar à listagem após criar a categoria
            header("Location: index.php");
            exit;

        } catch (PDOException $e) {

            // Verificar se a categoria já existe
            if (($e->errorInfo[1] ?? 0) == 1062) {
                $erro = "Esta categoria já existe.";
            } else {
                error_log($e->getMessage());
                $erro = "Não foi possível criar a categoria.";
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

    <title>TechStore - Nova Categoria</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <!-- Cabeçalho -->
    <header>
        <h1>TechStore</h1>
        <p>Gestão de Categorias</p>
    </header>

    <main class="container">

        <a href="index.php" class="btn-voltar">
            ← Voltar às categorias
        </a>

        <!-- Formulário de criação -->
        <section class="formulario">

            <h2>Nova Categoria</h2>

            <!-- Apresentar mensagens de erro -->
            <?php if (!empty($erro)): ?>
                <div class="mensagem-erro" role="alert">
                    <?= htmlspecialchars($erro) ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <!-- Token de proteção -->
                <input type="hidden" name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                <!-- Nome da categoria -->
                <label for="nome">Nome da categoria</label>

                <input type="text"
                       id="nome"
                       name="nome"
                       maxlength="100"
                       placeholder="Ex.: Computadores"
                       value="<?= htmlspecialchars($nome) ?>"
                       required>

                <!-- Descrição da categoria -->
                <label for="descricao">Descrição</label>

                <textarea id="descricao"
                          name="descricao"
                          rows="4"
                          maxlength="255"
                          placeholder="Descrição da categoria"><?= htmlspecialchars($descricao) ?></textarea>

                <!-- Botão de submissão -->
                <button type="submit" class="btn-criar">
                    Guardar categoria
                </button>

            </form>

        </section>

    </main>

    <footer>
        <p>TechStore | José Abreu | ISTEC 2026/2027</p>
    </footer>

</body>
</html>