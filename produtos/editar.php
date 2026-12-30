<?php

// Iniciar a sessão
session_start();

// Importar a ligação e a função de carregamento de imagens
require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/../config/upload.php';

$erro = "";

// Obter e validar o ID do produto
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: index.php");
    exit;
}

// Consultar o produto selecionado
$stmt = $pdo->prepare(
    "SELECT * FROM produtos WHERE id_produto = :id"
);

$stmt->execute([':id' => $id]);
$produto = $stmt->fetch(PDO::FETCH_ASSOC);

// Verificar se o produto existe
if (!$produto) {
    header("Location: index.php");
    exit;
}

// Consultar as categorias e fornecedores
$categorias = $pdo->query(
    "SELECT * FROM categorias ORDER BY nome"
)->fetchAll(PDO::FETCH_ASSOC);

$fornecedores = $pdo->query(
    "SELECT * FROM fornecedores ORDER BY nome"
)->fetchAll(PDO::FETCH_ASSOC);

// Guardar os dados atuais do produto
$nome = $produto['nome'];
$descricao = $produto['descricao'] ?? '';
$preco = $produto['preco'];
$stock = $produto['stock'];
$id_categoria = $produto['id_categoria'];
$id_fornecedor = $produto['id_fornecedor'];
$imagemAtual = $produto['imagem'];

// Gerar token de proteção
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Verificar se o formulário foi submetido
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Obter os novos valores
    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $preco = str_replace(',', '.', $_POST['preco'] ?? '');

    $stock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);

    $id_categoria = filter_input(
        INPUT_POST, 'id_categoria', FILTER_VALIDATE_INT
    );

    $id_fornecedor = filter_input(
        INPUT_POST, 'id_fornecedor', FILTER_VALIDATE_INT
    );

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

        $novaImagem = null;

        try {
            // Carregar uma nova imagem, caso seja selecionada
            $novaImagem = guardarImagem($_FILES['imagem']);

            // Manter a imagem anterior se não existir uma nova
            $imagem = $novaImagem ?? $imagemAtual;

            // Preparar a atualização do produto
            $sql = "UPDATE produtos SET
                        nome = :nome,
                        descricao = :descricao,
                        preco = :preco,
                        stock = :stock,
                        imagem = :imagem,
                        id_categoria = :id_categoria,
                        id_fornecedor = :id_fornecedor
                    WHERE id_produto = :id";

            $stmt = $pdo->prepare($sql);

            // Executar a atualização
            $stmt->execute([
                ':nome' => $nome,
                ':descricao' => $descricao,
                ':preco' => $preco,
                ':stock' => $stock,
                ':imagem' => $imagem,
                ':id_categoria' => $id_categoria,
                ':id_fornecedor' => $id_fornecedor,
                ':id' => $id
            ]);

            // Remover a fotografia antiga após atualizar o produto
            if ($novaImagem !== null && !empty($imagemAtual)) {

                $caminhoAntigo = __DIR__ . '/../uploads/'
                               . basename($imagemAtual);

                if (is_file($caminhoAntigo)) {
                    unlink($caminhoAntigo);
                }
            }

            // Regressar à listagem
            header("Location: index.php");
            exit;

        } catch (PDOException $e) {

            // Remover a nova imagem caso a atualização falhe
            if ($novaImagem !== null) {
                unlink(__DIR__ . '/../uploads/' . $novaImagem);
            }

            error_log($e->getMessage());
            $erro = "Não foi possível atualizar o produto.";

        } catch (RuntimeException $e) {

            // Apresentar erros do carregamento da imagem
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

    <title>TechStore - Editar Produto</title>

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

        <!-- Formulário de edição -->
        <section class="formulario">

            <h2>Editar Produto</h2>

            <!-- Apresentar mensagens de erro -->
            <?php if (!empty($erro)): ?>
                <div class="mensagem-erro" role="alert">
                    <?= htmlspecialchars($erro) ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">

                <!-- Token de proteção -->
                <input type="hidden" name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                <!-- Nome atual -->
                <label for="nome">Nome do produto</label>
                <input type="text" id="nome" name="nome"
                       maxlength="150"
                       value="<?= htmlspecialchars($nome) ?>"
                       required>

                <!-- Descrição atual -->
                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao"
                          rows="3" maxlength="255"><?= htmlspecialchars($descricao) ?></textarea>

                <!-- Preço atual -->
                <label for="preco">Preço (€)</label>
                <input type="number" id="preco" name="preco"
                       step="0.01" min="0" max="99999999.99"
                       value="<?= htmlspecialchars($preco) ?>"
                       required>

                <!-- Stock atual -->
                <label for="stock">Stock</label>
                <input type="number" id="stock" name="stock"
                       min="0" max="2147483647"
                       value="<?= htmlspecialchars((string)$stock) ?>"
                       required>

                <!-- Selecionar categoria -->
                <label for="id_categoria">Categoria</label>

                <select id="id_categoria" name="id_categoria" required>

                    <?php foreach ($categorias as $categoria): ?>

                        <option value="<?= $categoria['id_categoria'] ?>"
                            <?= $id_categoria == $categoria['id_categoria'] ? 'selected' : '' ?>>

                            <?= htmlspecialchars($categoria['nome']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

                <!-- Selecionar fornecedor -->
                <label for="id_fornecedor">Fornecedor</label>

                <select id="id_fornecedor" name="id_fornecedor" required>

                    <?php foreach ($fornecedores as $fornecedor): ?>

                        <option value="<?= $fornecedor['id_fornecedor'] ?>"
                            <?= $id_fornecedor == $fornecedor['id_fornecedor'] ? 'selected' : '' ?>>

                            <?= htmlspecialchars($fornecedor['nome']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

                <!-- Apresentar a imagem atual -->
                <label>Imagem atual</label>

                <?php if (!empty($imagemAtual)): ?>

                    <img
                        src="../uploads/<?= rawurlencode(basename($imagemAtual)) ?>"
                        alt="Imagem atual do produto"
                        class="imagem-produto">

                <?php else: ?>

                    <p>Sem imagem registada.</p>

                <?php endif; ?>

                <!-- Permitir a substituição da imagem -->
                <label for="imagem">Nova imagem (opcional)</label>

                <input type="file" id="imagem" name="imagem"
                       accept="image/jpeg,image/png,image/webp">

                <!-- Guardar alterações -->
                <button type="submit" class="btn-editar">
                    Guardar alterações
                </button>

            </form>

        </section>

    </main>

    <footer>
        <p>TechStore | José ZAZA | ISTEC 2026/2027</p>
    </footer>

</body>
</html>