<?php

header("Content-Type:application/json; charset=UTF-8");
if($_SERVER['REQUEST_METHOD']=="POST"){
    if(
        isset($_POST['num']) && 
        isset($_POST['nome']) &&
        isset($_POST['turma']) ){
    $novo = [
      'num'=>$_POST['num'],
      'nome'=>$_POST['nome'],
      'turma'=>$_POST['turma'] 

    ];  

    $dados  = file_get_contents("Alunos.json");
    $alunos = json_decode($dados,true);
    $alunos[]=$novo;
    $json = json_encode($alunos,JSON_PRETTY_PRINT);
    file_put_contents("Alunos.json",$json);
    echo json_encode([
     'success'=>true,
     'mensagem'=>$novo
    ]);

 }

}