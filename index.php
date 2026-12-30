<?php

// Importar a ligação à base de dados
require_once __DIR__ . '/config/conexao.php';

// Contar os produtos registados
$totalProdutos = $pdo->query(
    "SELECT COUNT(*) FROM produtos"
)->fetchColumn();

// Contar as categorias registadas
$totalCategorias = $pdo->query(
    "SELECT COUNT(*) FROM categorias"
)->fetchColumn();

// Contar os fornecedores registados
$totalFornecedores = $pdo->query(
    "SELECT COUNT(*) FROM fornecedores"
)->fetchColumn();

?>

<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>TechStore - Painel de Gestão</title>

    <!-- Importar a folha de estilos CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- Cabeçalho do sistema -->
    <header>
        <h1>TechStore</h1>
        <p>Sistema de Gestão de Produtos Informáticos</p>
    </header>

    <!-- Conteúdo principal -->
    <main class="container">

        <h2>Painel de Gestão</h2>

        <!-- Indicadores com dados reais da base de dados -->
        <section class="indicadores">

            <div class="card">
                <h3>Produtos</h3>
                <span><?= $totalProdutos ?></span>
            </div>

            <div class="card">
                <h3>Categorias</h3>
                <span><?= $totalCategorias ?></span>
            </div>

            <div class="card">
                <h3>Fornecedores</h3>
                <span><?= $totalFornecedores ?></span>
            </div>

        </section>

        <!-- Menu de navegação -->
        <nav class="menu">
            <a href="produtos/index.php">Gerir Produtos</a>
            <a href="categorias/index.php">Gerir Categorias</a>
            <a href="trabalhos/index.php">Trabalhos Anteriores</a>
        </nav>

    </main>

    <!-- Rodapé do projeto -->
    <footer>
        <p>TechStore | José Zaza| ISTEC 2026/2027</p>
    </footer>

</body>
</html>