<?php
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

$sql = "INSERT INTO cursos(
            nome_curso,
            descricao,
            carga_horaria,
            preco_total,
            data_inicio,
            vagas_disponiveis
        )
        VALUES (
            '$nome_curso',
            '$descricao',
            '$carga_horaria',
            '$preco_total',
            '$data_inicio',
            '$vagas_disponiveis'
        )";

// echo $sql;

$con->query($sql);

header('Location: ../view/listar.php');
?>