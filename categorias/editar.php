<?php

// Iniciar a sessão
session_start();

// Importar a ligação à base de dados
require_once __DIR__ . '/../config/conexao.php';

$erro = "";

// Obter e validar o ID enviado através do endereço
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Verificar se o identificador é válido
if (!$id || $id < 1) {
    header("Location: index.php");
    exit;
}

// Consultar a categoria selecionada
$sql = "SELECT * FROM categorias WHERE id_categoria = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);

// Obter os dados da categoria
$categoria = $stmt->fetch(PDO::FETCH_ASSOC);

// Verificar se a categoria existe
if (!$categoria) {
    header("Location: index.php");
    exit;
}

// Guardar os dados atuais
$nome = $categoria['nome'];
$descricao = $categoria['descricao'] ?? '';

// Gerar um token de proteção do formulário
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Verificar se o formulário foi submetido
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Obter os novos valores
    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');

    // Validar os dados recebidos
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $erro = "Pedido inválido.";

    } elseif (empty($nome)) {
        $erro = "O nome da categoria é obrigatório.";

    } elseif (mb_strlen($nome) > 100 || mb_strlen($descricao) > 255) {
        $erro = "Os campos excedem o limite de caracteres.";

    } else {

        try {
            // Preparar a atualização da categoria
            $sql = "UPDATE categorias
                    SET nome = :nome,
                        descricao = :descricao
                    WHERE id_categoria = :id";

            $stmt = $pdo->prepare($sql);

            // Executar a atualização
            $stmt->execute([
                ':nome' => $nome,
                ':descricao' => $descricao,
                ':id' => $id
            ]);

            // Regressar à listagem
            header("Location: index.php");
            exit;

        } catch (PDOException $e) {

            // Tratar nomes duplicados e outros erros
            if (($e->errorInfo[1] ?? 0) == 1062) {
                $erro = "Já existe uma categoria com esse nome.";
            } else {
                error_log($e->getMessage());
                $erro = "Não foi possível atualizar a categoria.";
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

    <title>TechStore - Editar Categoria</title>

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

        <!-- Formulário de edição -->
        <section class="formulario">

            <h2>Editar Categoria</h2>

            <!-- Apresentar possíveis erros -->
            <?php if (!empty($erro)): ?>
                <div class="mensagem-erro" role="alert">
                    <?= htmlspecialchars($erro) ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <!-- Token de proteção -->
                <input type="hidden"
                       name="csrf_token"
                       value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                <!-- Apresentar o nome atual -->
                <label for="nome">Nome da categoria</label>

                <input type="text"
                       id="nome"
                       name="nome"
                       maxlength="100"
                       value="<?= htmlspecialchars($nome) ?>"
                       required>

                <!-- Apresentar a descrição atual -->
                <label for="descricao">Descrição</label>

                <textarea id="descricao"
                          name="descricao"
                          rows="4"
                          maxlength="255"><?= htmlspecialchars($descricao) ?></textarea>

                <!-- Guardar as alterações -->
                <button type="submit" class="btn-editar">
                    Guardar alterações
                </button>

            </form>

        </section>

    </main>

    <footer>
        <p>TechStore | José Abreu | ISTEC 2026/2027</p>
    </footer>

</body>
</html>