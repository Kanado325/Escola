<?php
require_once "../../conexao.php";
    
    if(isset($_POST['aluno'])){
        $alunoId = $_POST['aluno'];
    }
    if(isset($_POST['curso'])){
        $cursoId = $_POST['curso'];
    }
    
    $sql = "INSERT INTO matriculas(aluno_id, curso_id)
        VALUES ($alunoId, $cursoId)";
// echo $sql;

if ($con->query($sql)) {

    // Atualizar vagas
    $sql2 = "UPDATE cursos
             SET vagas_disponiveis = vagas_disponiveis - 1
             WHERE id = '$cursoId'";

    $con->query($sql2);
}
$con->query($sql);
header('Location: ../view/listar.php');
?>

