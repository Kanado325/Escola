<?php
    require_once "../../conexao.php";

    $id_matricula = isset($_GET['id']) ? intval($_GET['id']) : 0;

    if ($id_matricula > 0) {
        $sql = "SELECT 
                    matriculas.id,
                    matriculas.aluno_id,
                    matriculas.curso_id,
                    matriculas.data_cadastro as data,
                    alunos.nome AS nome_aluno,
                    cursos.nome_curso AS nome_curso
                FROM matriculas
                INNER JOIN alunos ON matriculas.aluno_id = alunos.id
                INNER JOIN cursos ON matriculas.curso_id = cursos.id
                WHERE matriculas.id = ?";
                
        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $id_matricula);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $rowMatriculas = $result->fetch_assoc();
        $stmt->close();
    }

    if (!$rowMatriculas) {
        die("Matrícula não encontrada.");
    }

    $resultAlunos = $con->query("SELECT id, nome FROM alunos");
    $resultCursos = $con->query("SELECT id, nome_curso FROM cursos");
    
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Matrícula</title>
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

        <h1>Editar Matrícula</h1>
        <form action="../controller/editar.php" method="POST" class="formulario">

            <div class="form-group">
                <label for="aluno">Aluno</label>
                <select name="aluno" id="aluno">
                    <option value="<?= $rowMatriculas['aluno_id'] ?>"><?= $rowMatriculas['nome_aluno'] ?></option>

                    <?php while($rowAluno = $resultAlunos->fetch_assoc()): ?>
                        <option value="<?= urlencode($rowAluno['id']) ?>">
                            <?= htmlspecialchars($rowAluno['nome'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endwhile; ?>

                </select>
            </div>

            <div class="form-group">
                <label for="curso">Curso</label>
                <select name="curso" id="curso">
                    <?php while($rowCursos = $resultCursos->fetch_assoc()): ?>
                        <option value="<?= urlencode($rowCursos['id']) ?>">
                            <?= htmlspecialchars($rowCursos['nome_curso'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="data">Data Matrícula</label>
                <input type="datetime-local" name="data" id="data" value="<?= $rowMatriculas['data'] ?>">
            </div>

            <input type="hidden" name="id" value="<?= $id_matricula; ?>">

            <button type="submit" class="btn-salvar">
                Salvar Matrícula
            </button>

        </form>

    </div>
</body>
</html>