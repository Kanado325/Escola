<?php
    require_once '../../conexao.php';

    if(isset($_POST['id'])){
        $id = $_POST['id'];
    }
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
        
    if(isset($_POST['data_matricula'])){
        $data_matricula = $_POST['data_matricula'];
    }
        
    if(isset($_POST['ativo'])){
        $ativo = $_POST['ativo'];
    }

    if(!empty($id)
        &&!empty($nome) 
        && !empty($email) 
        && !empty($data_nascimento) 
        && !empty($telefone) 
        && !empty($mensalidade) 
        && !empty($data_matricula) 
        && isset($ativo)) {
        $sql = "UPDATE alunos SET nome = '$nome', email = '$email', data_nascimento = '$data_nascimento', telefone = '$telefone', mensalidade = '$mensalidade', data_matricula = '$data_matricula', ativo = '$ativo' WHERE id = '$id'";
        $update = $con->query($sql);
        var_dump($update);
        if($update) {
            header("location: ../view/listar.php");
            exit;
        }
    }
?>