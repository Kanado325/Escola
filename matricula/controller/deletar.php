<?php
include_once "../../conexao.php";

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $stmt = $con->prepare("SELECT curso_id FROM matriculas WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $resultado = $stmt->get_result();
    $matricula = $resultado->fetch_assoc();

    $stmt->close();

    if ($matricula) {

        $curso_id = $matricula['curso_id'];

        $stmt = $con->prepare("DELETE FROM matriculas WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        $stmt = $con->prepare("UPDATE cursos SET vagas_disponiveis = vagas_disponiveis + 1 WHERE id = ?");
        $stmt->bind_param("i", $curso_id);
        $stmt->execute();
        $stmt->close();
    }

    header('Location: ../view/listar.php');
    exit;
}
?>