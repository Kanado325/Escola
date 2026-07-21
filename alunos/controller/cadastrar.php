<?php
require_once "../../conexao.php";

if(isset($_POST['nome'])){
    $nome = $_POST['nome'];
}
if(isset($_POST['email'])){
    $email = $_POST['email'];
}
if(isset($_POST['data_nascimento'])){
    $data_nascimento = $_POST['data_nascimento'];
}   
if(isset($_POST['telefone'])){
    $telefone = $_POST['telefone'];
}
if(isset($_POST['mensalidade'])){
    $mensalidade = $_POST['mensalidade'];
}

if(isset($_POST['ativo'])){
    $ativo = $_POST['ativo'];
}

$sql = "INSERT INTO alunos(nome, email, data_nascimento, telefone, mensalidade, ativo)
        VALUES ('$nome','$email','$data_nascimento','$telefone','$mensalidade','$ativo')";
// echo $sql;
$con->query($sql);
header('Location: ../view/listar.php');
?>