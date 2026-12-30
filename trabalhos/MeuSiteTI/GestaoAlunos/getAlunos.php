<?php

header("Content-Type:application/json; charset=UTF-8");
$ficheiro ="Alunos.json";
if(!file_exists($ficheiro)){
http_response_code(404);
echo json_encode([
 'erro'=>true,
  'mensagem'=>"Ficheiro não existe"
]);
exit;
}

$stream  = file_get_contents($ficheiro);
$alunos  = json_decode($stream);
echo json_encode($alunos);