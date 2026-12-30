<?php

// Iniciar a sessão
session_start();

// Importar a ligação à base de dados e a função de upload
require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/../config/upload.php';

// Consultar as categorias disponíveis
$categorias = $pdo->query(
    "SELECT * FROM categorias ORDER BY nome"
)->fetchAll(PDO::FETCH_ASSOC);

// Consultar os fornecedores disponíveis
$fornecedores = $pdo->query(
    "SELECT * FROM fornecedores ORDER BY nome"
)->fetchAll(PDO::FETCH_ASSOC);

// Inicializar as variáveis do formulário
$erro = "";
$nome = "";
$descricao = "";
$preco = "";
$stock = 0;
$id_categoria = "";
$id_fornecedor = "";

// Gerar um token de proteção
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Verificar se o formulário foi submetido
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Obter os dados do formulário
    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $preco = str_replace(',', '.', $_POST['preco'] ?? '');

    $stock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);
    $id_categoria = filter_input(INPUT_POST, 'id_categoria', FILTER_VALIDATE_INT);
    $id_fornecedor = filter_input(INPUT_POST, 'id_fornecedor', FILTER_VALIDATE_INT);

    // Validar os dados recebidos
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $erro = "Pedido inválido.";

    } elseif (empty($nome) || mb_strlen($nome) > 150) {
        $erro = "Introduz um nome válido.";

    } elseif (mb_strlen($descricao) > 255) {
        $erro = "A descrição é demasiado longa.";

    } elseif (!preg_match('/^\d{1,8}(\.\d{1,2})?$/D', $preco)) {
        $erro = "Introduz um preço válido.";

    } elseif ($stock === false || $stock === null || $stock < 0 || $stock > 2147483647) {
        $erro = "Introduz uma quantidade válida.";

    } elseif (!$id_categoria || !$id_fornecedor) {
        $erro = "Seleciona uma categoria e um fornecedor.";

    } else {

        $imagem = null;

        try {
            // Validar e guardar a imagem selecionada
            $imagem = guardarImagem($_FILES['imagem']);

            // Preparar a instrução de inserção
            $sql = "INSERT INTO produtos
                    (nome, descricao, preco, stock, imagem,
                     id_categoria, id_fornecedor)
                    VALUES
                    (:nome, :descricao, :preco, :stock, :imagem,
                     :id_categoria, :id_fornecedor)";

            $stmt = $pdo->prepare($sql);

            // Inserir os dados na base de dados
            $stmt->execute([
                ':nome' => $nome,
                ':descricao' => $descricao,
                ':preco' => $preco,
                ':stock' => $stock,
                ':imagem' => $imagem,
                ':id_categoria' => $id_categoria,
                ':id_fornecedor' => $id_fornecedor
            ]);

            // Regressar à listagem de produtos
            header("Location: index.php");
            exit;

        } catch (PDOException $e) {

            // Remover a imagem se a inserção falhar
            if ($imagem !== null) {
                unlink(__DIR__ . '/../uploads/' . $imagem);
            }

            // Registar o erro e apresentar uma mensagem
            error_log($e->getMessage());
            $erro = "Não foi possível registar o produto.";

        } catch (RuntimeException $e) {

            // Apresentar erros relacionados com a imagem
            $erro = $e->getMessage();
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

    <title>TechStore - Novo Produto</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <!-- Cabeçalho -->
    <header>
        <h1>TechStore</h1>
        <p>Gestão de Produtos</p>
    </header>

    <main class="container">

        <a href="index.php" class="btn-voltar">
            ← Voltar aos produtos
        </a>

        <!-- Formulário de criação -->
        <section class="formulario">

            <h2>Novo Produto</h2>

            <!-- Apresentar possíveis erros -->
            <?php if (!empty($erro)): ?>
                <div class="mensagem-erro" role="alert">
                    <?= htmlspecialchars($erro) ?>
                </div>
            <?php endif; ?>

            <!-- Permitir o envio de dados e ficheiros -->
            <form method="POST" enctype="multipart/form-data">

                <!-- Token de proteção -->
                <input type="hidden" name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                <!-- Nome do produto -->
                <label for="nome">Nome do produto</label>
                <input type="text" id="nome" name="nome"
                       maxlength="150"
                       value="<?= htmlspecialchars($nome) ?>"
                       required>

                <!-- Descrição -->
                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao"
                          rows="3" maxlength="255"><?= htmlspecialchars($descricao) ?></textarea>

                <!-- Preço -->
                <label for="preco">Preço (€)</label>
                <input type="number" id="preco" name="preco"
                       step="0.01" min="0" max="99999999.99"
                       value="<?= htmlspecialchars($preco) ?>"
                       required>

                <!-- Quantidade em stock -->
                <label for="stock">Stock</label>
                <input type="number" id="stock" name="stock"
                       min="0" max="2147483647"
                       value="<?= htmlspecialchars((string)$stock) ?>"
                       required>

                <!-- Categorias carregadas da base de dados -->
                <label for="id_categoria">Categoria</label>

                <select id="id_categoria" name="id_categoria" required>

                    <option value="">Selecionar categoria</option>

                    <?php foreach ($categorias as $categoria): ?>

                        <option value="<?= $categoria['id_categoria'] ?>"
                            <?= $id_categoria == $categoria['id_categoria'] ? 'selected' : '' ?>>

                            <?= htmlspecialchars($categoria['nome']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

                <!-- Fornecedores carregados da base de dados -->
                <label for="id_fornecedor">Fornecedor</label>

                <select id="id_fornecedor" name="id_fornecedor" required>

                    <option value="">Selecionar fornecedor</option>

                    <?php foreach ($fornecedores as $fornecedor): ?>

                        <option value="<?= $fornecedor['id_fornecedor'] ?>"
                            <?= $id_fornecedor == $fornecedor['id_fornecedor'] ? 'selected' : '' ?>>

                            <?= htmlspecialchars($fornecedor['nome']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

                <!-- Selecionar a imagem do produto -->
                <label for="imagem">Imagem do produto</label>

                <input type="file" id="imagem" name="imagem"
                       accept="image/jpeg,image/png,image/webp">

                <!-- Botão de submissão -->
                <button type="submit" class="btn-criar">
                    Guardar produto
                </button>

            </form>

        </section>

    </main>

    <footer>
        <p>TechStore | José Abreu | ISTEC 2026/2027</p>
    </footer>

</body>
</html>