<?php
    require_once "../../conexao.php";
    if(isset($_GET['id'])) {
        $id = $_GET['id'];
        $sql = "SELECT * FROM cursos WHERE id = '$id'";
        $result = $con->query($sql);
        $row = $result->fetch_assoc();
    }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update de Curso</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#f4f6f9;
            padding:40px;
        }

        .container{
            max-width:1000px;
            margin:auto;
            background:#fff;
            padding:30px;
            border-radius:12px;
            box-shadow:0 4px 12px rgba(0,0,0,.1);
        }

        h1{
            margin-bottom:20px;
            color:#333;
        }

        .voltar{
            display:inline-block;
            margin-bottom:20px;
            text-decoration:none;
            color:#2563eb;
            font-weight:bold;
        }

        .green {
            background: green;
            color black;
        }
        .danger {
            background: red;
            color: white;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th{
            background:#2563eb;
            color:#fff;
            padding:12px;
            text-align:left;
        }

        td{
            padding:12px;
            border-bottom:1px solid #ddd;
        }

        tr:hover{
            background:#f8fafc;
        }

        .formulario{
            display:flex;
            flex-direction:column;
            gap:18px;
            margin-top:20px;
        }

        .form-group{
            display:flex;
            flex-direction:column;
        }

        .form-group label{
            margin-bottom:6px;
            font-weight:bold;
            color:#333;
        }

        .form-group input,
        .form-group select{
            padding:12px;
            border:1px solid #d1d5db;
            border-radius:8px;
            font-size:15px;
            outline:none;
            transition:.3s;
        }

        .form-group input:focus,
        .form-group select:focus{
            border-color:#2563eb;
            box-shadow:0 0 0 3px rgba(37,99,235,.15);
        }

        .btn-salvar{
            background:#2563eb;
            color:#fff;
            border:none;
            padding:14px;
            border-radius:8px;
            cursor:pointer;
            font-size:16px;
            font-weight:bold;
            transition:.3s;
        }

        .btn-salvar:hover{
            background:#1d4ed8;
        }
    </style>
</head>
<body>

    <div class="container">

        <a href="../../index.php" class="voltar">← Voltar</a>

        <h1>Editar Curso</h1>
        <form action="../controller/editar.php" method="POST" class="formulario">

            <div class="form-group">
                <label for="nome_curso">Nome do Curso</label>
                <input type="text" name="nome_curso" id="nome_curso" value="<?= $row['nome_curso'] ?>" required>
            </div>

            <div class="form-group">
                <label for="descricao">Descrição</label>
                <textarea name="descricao" id="descricao" rows="5"><?= $row['descricao'] ?></textarea>
            </div>

            <div class="form-group">
                <label for="carga_horaria">Carga Horária (horas)</label>
                <input type="number" name="carga_horaria" id="carga_horaria" min="1" value="<?= $row['carga_horaria'] ?>" required>
            </div>

            <div class="form-group">
                <label for="preco_total">Preço Total (R$)</label>
                <input type="number" step="0.01" min="0" name="preco_total" id="preco_total" value="<?= $row['preco_total'] ?>" required>
            </div>

            <div class="form-group">
                <label for="data_inicio">Data de Início</label>
                <input type="date" name="data_inicio" id="data_inicio" value="<?= $row['data_inicio'] ?>" required>
            </div>

            <div class="form-group">
                <label for="vagas_disponiveis">Vagas Disponíveis</label>
                <input type="number" name="vagas_disponiveis" id="vagas_disponiveis" min="0" value="<?= $row['vagas_disponiveis'] ?>"" required>
            </div>

            <input type="hidden" name="id" value="<?= $id ?>">

            <button type="submit" class="btn-salvar">
                Salvar Curso
            </button>

        </form>

    </div>

</body>
</html>