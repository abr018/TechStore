<?php

// Importar a ligação à base de dados
require_once __DIR__ . '/../config/conexao.php';

// Consultar todas as categorias por ordem alfabética
$sql = "SELECT * FROM categorias ORDER BY nome ASC";

// Executar a consulta SQL
$stmt = $pdo->query($sql);

// Guardar os resultados num array associativo
$categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>TechStore - Categorias</title>

    <!-- Importar os estilos do projeto -->
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <!-- Cabeçalho -->
    <header>
        <h1>TechStore</h1>
        <p>Gestão de Categorias</p>
    </header>

    <main class="container">

        <!-- Botões de navegação -->
        <div class="acoes-topo">
            <a href="../index.php" class="btn-voltar">
                ← Voltar ao painel
            </a>

            <a href="criar.php" class="btn-criar">
                + Nova categoria
            </a>
        </div>

        <h2>Categorias registadas</h2>

        <!-- Tabela de categorias -->
        <div class="tabela-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Descrição</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>

                    <!-- Verificar se existem categorias -->
                    <?php if (empty($categorias)): ?>

                        <tr>
                            <td colspan="4">
                                Nenhuma categoria registada.
                            </td>
                        </tr>

                    <?php else: ?>

                        <!-- Percorrer todas as categorias -->
                        <?php foreach ($categorias as $categoria): ?>

                            <tr>
                                <td>
                                    <?= $categoria['id_categoria'] ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($categoria['nome']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($categoria['descricao'] ?? '') ?>
                                </td>

                               <td>
                                <!-- Botão para editar a categoria -->
                                <a class="btn-editar"
                                href="editar.php?id=<?= $categoria['id_categoria'] ?>">
                                    Editar
                                </a>

                                <!-- Botão para eliminar a categoria -->
                                <a class="btn-eliminar"
                                href="eliminar.php?id=<?= $categoria['id_categoria'] ?>">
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
        <p>TechStore | José Abreu | ISTEC 2026/2027</p>
    </footer>

</body>
</html>