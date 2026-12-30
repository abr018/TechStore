<?php

// Importar a ligação à base de dados
require_once __DIR__ . '/../config/conexao.php';

// Consultar os produtos, categorias e fornecedores
$sql = "SELECT produtos.*,
               categorias.nome AS categoria,
               fornecedores.nome AS fornecedor

        FROM produtos

        INNER JOIN categorias
            ON produtos.id_categoria = categorias.id_categoria

        INNER JOIN fornecedores
            ON produtos.id_fornecedor = fornecedores.id_fornecedor

        ORDER BY produtos.nome ASC";

// Executar a consulta
$stmt = $pdo->query($sql);

// Guardar todos os produtos num array associativo
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>TechStore - Produtos</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <!-- Cabeçalho -->
    <header>
        <h1>TechStore</h1>
        <p>Gestão de Produtos</p>
    </header>

    <main class="container">

        <!-- Botões de navegação -->
        <div class="acoes-topo">

            <a href="../index.php" class="btn-voltar">
                ← Voltar ao painel
            </a>

            <a href="criar.php" class="btn-criar">
                + Novo produto
            </a>

        </div>

        <h2>Produtos registados</h2>

        <!-- Tabela de produtos -->
        <div class="tabela-container">
            <table>

                <thead>
                    <tr>
                        <th>Imagem</th>
                        <th>Produto</th>
                        <th>Categoria</th>
                        <th>Fornecedor</th>
                        <th>Preço</th>
                        <th>Stock</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>

                    <!-- Verificar se existem produtos -->
                    <?php if (empty($produtos)): ?>

                        <tr>
                            <td colspan="7">
                                Nenhum produto registado.
                            </td>
                        </tr>

                    <?php else: ?>

                        <!-- Percorrer todos os produtos -->
                        <?php foreach ($produtos as $produto): ?>

                            <tr>

                                <!-- Apresentar a imagem do produto -->
                                <td>
                                    <?php if (!empty($produto['imagem'])): ?>

                                        <img
                                            src="../uploads/<?= rawurlencode(basename($produto['imagem'])) ?>"
                                            alt="<?= htmlspecialchars($produto['nome']) ?>"
                                            class="imagem-produto">

                                    <?php else: ?>

                                        <span class="sem-imagem">
                                            Sem imagem
                                        </span>

                                    <?php endif; ?>
                                </td>

                                <!-- Informações do produto -->
                                <td>
                                    <?= htmlspecialchars($produto['nome']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($produto['categoria']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($produto['fornecedor']) ?>
                                </td>

                                <!-- Formatar o preço em euros -->
                                <td>
                                    <?= number_format($produto['preco'], 2, ',', '.') ?> €
                                </td>

                                <!-- Apresentar a quantidade disponível -->
                                <td>
                                    <?= $produto['stock'] ?>
                                </td>

                                <!-- Botões de ações -->
                                <td>
                                    <a class="btn-editar"
                                       href="editar.php?id=<?= $produto['id_produto'] ?>">
                                        Editar
                                    </a>

                                    <a class="btn-eliminar"
                                       href="eliminar.php?id=<?= $produto['id_produto'] ?>">
                                        Eliminar
                                    </a>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>
        </div>

    </main>

    <!-- Rodapé -->
    <footer>
        <p>TechStore | José ZAZA| ISTEC 2026/2027</p>
    </footer>

</body>
</html>