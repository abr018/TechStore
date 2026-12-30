<?php

header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] == "PUT") {
    parse_str(file_get_contents("php://input"),$_POST);

//    echo json_encode($_POST);

//    exit;    

    if (
        isset($_POST['num']) &&
        isset($_POST['nome']) &&
        isset($_POST['turma'])
    ) {

        $num = $_POST['num'];
        $nome = $_POST['nome'];
        $turma = $_POST['turma'];

        // Read JSON
        $data = file_get_contents("Alunos.json");

        // JSON -> PHP array
        $alunos = json_decode($data, true);

        $encontrado = false;

        // Search aluno
        foreach ($alunos as &$aluno) {

            if ($aluno['num'] == $num) {

                $aluno['nome'] = $nome;
                $aluno['turma'] = $turma;

                $encontrado = true;
                break;
            }
        }

        // If not found
        if (!$encontrado) {
            echo json_encode([
                "success" => false,
                "message" => "Aluno não encontrado"
            ]);
            exit;
        }

        // PHP array -> JSON
        $json = json_encode($alunos, JSON_PRETTY_PRINT);

        // Save
        file_put_contents("Alunos.json", $json);

        echo json_encode([
            "success" => true,
            "message" => "Aluno alterado"
        ]);
    }
}


