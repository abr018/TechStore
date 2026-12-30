<?php

// Lista dos trabalhos desenvolvidos durante o semestre
$trabalhos = [

    [
        "titulo" => "MeuSiteTI",
        "descricao" => "Website académico desenvolvido em HTML, CSS e JavaScript.",
        "ficheiro" => "MeuSiteTI/index.html",
        "tecnologia" => "HTML / CSS"
    ],

    [
        "titulo" => "Tecnologias Web",
        "descricao" => "Introdução às tecnologias de desenvolvimento web.",
        "ficheiro" => "MeuSiteTI/tecnologias.html",
        "tecnologia" => "HTML"
    ],

    [
        "titulo" => "Multimédia",
        "descricao" => "Integração de conteúdos multimédia numa página web.",
        "ficheiro" => "MeuSiteTI/multimedia.html",
        "tecnologia" => "Multimédia"
    ],

    [
        "titulo" => "Funções JavaScript",
        "descricao" => "Exercícios de funções, cálculos, promises e assincronismo.",
        "ficheiro" => "MeuSiteTI/Nov14.html",
        "tecnologia" => "JavaScript"
    ],

    [
        "titulo" => "Registo de Estudantes",
        "descricao" => "Formulários, validação e processamento de dados.",
        "ficheiro" => "MeuSiteTI/Form.html",
        "tecnologia" => "JavaScript"
    ],

    [
        "titulo" => "Arrays JavaScript",
        "descricao" => "Manipulação, transformação e filtragem de arrays.",
        "ficheiro" => "MeuSiteTI/Arrays.html",
        "tecnologia" => "JavaScript"
    ],

    [
        "titulo" => "Simulador de Dados",
        "descricao" => "Programação orientada a objetos, classes e eventos.",
        "ficheiro" => "MeuSiteTI/nov21.html",
        "tecnologia" => "JavaScript / POO"
    ],

    [
        "titulo" => "Exercícios PHP",
        "descricao" => "Soma de números positivos e utilização de sessões.",
        "ficheiro" => "MeuSiteTI/exercicios.php",
        "tecnologia" => "PHP"
    ],

    [
        "titulo" => "Gestão de Alunos",
        "descricao" => "Sistema de registo, consulta, edição e eliminação de alunos.",
        "ficheiro" => "MeuSiteTI/GestaoAlunos/alunos.html",
        "tecnologia" => "CRUD / PHP"
    ],

    [
        "titulo" => "Sábados Simpáticos",
        "descricao" => "Coleção de oito exercícios práticos de programação em PHP.",
        "ficheiro" => "MeuSiteTI/SabSimpaticos/index.php",
        "tecnologia" => "PHP"
    ]

];

?>

<!DOCTYPE html>
<html lang="pt-PT">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TechStore - Trabalhos Académicos</title>

    <!-- Reutilização do estilo do MeuSiteTI -->
    <link rel="stylesheet" href="MeuSiteTI/estilos.css?v=2">

    <style>

        /* Organização dos cartões */
        .trabalhos-grid {
            display: grid;
            grid-template-columns: repeat(
                auto-fit, minmax(min(100%, 260px), 1fr)
            );
            gap: 20px;
            margin-top: 30px;
        }

        /* Cartão individual */
        .trabalho-card {
            background: #121315;
            border: 1px solid #35363c;
            border-radius: 16px;
            padding: 25px;

            display: flex;
            flex-direction: column;
            align-items: flex-start;

            transition: transform 0.3s, border-color 0.3s,
                        box-shadow 0.3s;
        }

        /* Animação ao passar o rato */
        .trabalho-card:hover {
            transform: translateY(-5px);
            border-color: #6ee7b7;
            box-shadow: 0 10px 25px #00000030;
        }

        /* Identificação da tecnologia */
        .tecnologia {
            background: #18352e;
            color: #6ee7b7;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
        }

        /* Título do trabalho */
        .trabalho-card h2 {
            font-size: 21px;
            margin: 20px 0 10px;
            color: #f5f5f5;
        }

        /* Descrição do trabalho */
        .trabalho-card p {
            color: #a1a1aa;
            line-height: 1.7;
            margin-bottom: 25px;
            flex-grow: 1;
        }

        /* Botão de acesso ao trabalho */
        .btn-trabalho {
            display: block;
            width: 100%;
            padding: 12px;
            background: #2e293b;
            color: #c4b5fd;
            border-radius: 9px;
            text-decoration: none;
            text-align: center;
            font-weight: bold;
            box-sizing: border-box;
            transition: 0.2s;
        }

        .btn-trabalho:hover {
            background: #c4b5fd;
            color: #121315;
        }

        /* Total de trabalhos */
        .total-trabalhos {
            color: #6ee7b7;
            font-weight: bold;
        }

        /* Rodapé */
        .rodape {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #35363c;
            text-align: center;
            color: #a1a1aa;
            font-size: 14px;
        }

        /* Acessibilidade das animações */
        @media (prefers-reduced-motion: reduce) {
            .trabalho-card,
            .btn-trabalho {
                transition: none;
            }

            .trabalho-card:hover {
                transform: none;
            }
        }

    </style>

</head>

<body>

    <div id="container">

        <h1>Trabalhos Académicos</h1>

        <!-- Menu de navegação -->
        <nav>

            <a href="../index.php">
                Voltar ao TechStore
            </a>

            <a href="index.php" aria-current="page">
                Trabalhos Académicos
            </a>

        </nav>

        <h2>Portefólio de Desenvolvimento Web</h2>

        <p>
            Trabalhos e exercícios desenvolvidos ao longo
            do semestre, integrados no projeto final TechStore.
        </p>

        <!-- Contagem automática dos trabalhos -->
        <p class="total-trabalhos">
            <?= count($trabalhos) ?> áreas de estudo disponíveis
        </p>

        <!-- Apresentação dinâmica dos trabalhos -->
        <div class="trabalhos-grid">

            <?php foreach ($trabalhos as $trabalho): ?>

                <section class="trabalho-card">

                    <span class="tecnologia">
                        <?= htmlspecialchars($trabalho["tecnologia"]) ?>
                    </span>

                    <h2>
                        <?= htmlspecialchars($trabalho["titulo"]) ?>
                    </h2>

                    <p>
                        <?= htmlspecialchars($trabalho["descricao"]) ?>
                    </p>

                    <a class="btn-trabalho"
                       href="<?= htmlspecialchars($trabalho["ficheiro"]) ?>">
                        Abrir trabalho →
                    </a>

                </section>

            <?php endforeach; ?>

        </div>

        <!-- Identificação académica -->
        <footer class="rodape">

            TechStore | José ZAZA | ISTEC 2026/2027

        </footer>

    </div>

</body>

</html>