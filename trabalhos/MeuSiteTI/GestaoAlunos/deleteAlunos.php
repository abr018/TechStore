<?php

header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] == "DELETE") {
    parse_str(file_get_contents("php://input"), $_POST);

    if (isset($_POST['num'])) {

        $num = $_POST['num'];

        // Read JSON
        $data = file_get_contents("Alunos.json");

        // JSON -> PHP array
        $alunos = json_decode($data, true);

        $encontrado = false;

        foreach ($alunos as $i => $aluno) {

            if ($aluno['num'] == $num) {

                // Remove this aluno
                unset($alunos[$i]);

                $encontrado = true;
                break;
            }
        }

        if (!$encontrado) {
            echo json_encode([
                "success" => false,
                "message" => "Aluno não encontrado"
            ]);
            exit;
        }

        // Re-index array
        $alunos = array_values($alunos);

        // PHP array -> JSON
        $json = json_encode($alunos, JSON_PRETTY_PRINT);

        // Save
        file_put_contents("Alunos.json", $json);

        echo json_encode([
            "success" => true,
            "message" => "Aluno eliminado"
        ]);
    }
}




