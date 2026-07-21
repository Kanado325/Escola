<?php

// echo '<pre>';
// print_r($_POST);
// echo '</pre>';
// die();
require_once "../../conexao.php";

if(isset($_POST['aluno'])){
    $aluno = $_POST['aluno'];
}

if(isset($_POST['curso'])){
    $curso = $_POST['curso'];
}

if(isset($_POST['data'])){
    $data = $_POST['data'];
    $data_formatada = str_replace('T', ' ', $data);
}

if(isset($_POST['id'])){
    $id = $_POST['id'];
}

$sql = "UPDATE matriculas 
        SET aluno_id = ?, 
            curso_id = ?,
            data_cadastro = ?
        WHERE id = ?";

$stmt = $con->prepare($sql);

if ($stmt) {
    $stmt->bind_param("iisi", $aluno, $curso, $data_formatada, $id);
    
    if ($stmt->execute()) {
        header("location: ../view/listar.php");
    } else {
        echo "Erro ao atualizar: " . $stmt->error;
    }
}
?>