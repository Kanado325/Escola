<?php

// echo '<pre>';
// print_r($_POST);
// echo '</pre>';
// die();
require_once "../../conexao.php";

if(isset($_POST['nome_curso'])){
    $nome_curso = $_POST['nome_curso'];
}

if(isset($_POST['descricao'])){
    $descricao = $_POST['descricao'];
}

if(isset($_POST['carga_horaria'])){
    $carga_horaria = $_POST['carga_horaria'];
}

if(isset($_POST['preco_total'])){
    $preco_total = $_POST['preco_total'];
}

if(isset($_POST['data_inicio'])){
    $data_inicio = $_POST['data_inicio'];
}

if(isset($_POST['vagas_disponiveis'])){
    $vagas_disponiveis = $_POST['vagas_disponiveis'];
}

if(isset($_POST['id'])){
    $id = $_POST['id'];
}

$sql = "UPDATE cursos 
        SET nome_curso = '$nome_curso', 
            descricao = '$descricao', 
            carga_horaria = '$carga_horaria',
            preco_total = '$preco_total',
            data_inicio = '$data_inicio',
            vagas_disponiveis = '$vagas_disponiveis' WHERE id = '$id'";

$update = $con->query($sql);
if($update) {
    header("location: ../view/listar.php");
}
?>