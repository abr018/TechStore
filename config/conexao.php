<?php

// Configurações de acesso à base de dados
$host = "127.0.0.1";        // Endereço do servidor
$porta = 3306;              // Porta do MySQL
$baseDados = "techstore";   // Nome da base de dados
$utilizador = "root";       // Utilizador do MySQL
$password = "";             // Palavra-passe do XAMPP local

try {
    // Estabelecer a ligação à base de dados através de PDO
    // utf8mb4 permite utilizar acentos e caracteres especiais
    $pdo = new PDO(
        "mysql:host=$host;port=$porta;dbname=$baseDados;charset=utf8mb4",
        $utilizador,
        $password
    );

    // Configurar o PDO para lançar exceções em caso de erro
    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {

    // Registar os detalhes do erro no servidor
    error_log($e->getMessage());

    // Interromper a execução e apresentar uma mensagem ao utilizador
    die("Erro na ligação à base de dados.");
}