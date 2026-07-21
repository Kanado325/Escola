<?php
    require_once __DIR__ . "/../../conexao.php";

    if (isset($_GET['busca']) && trim($_GET['busca']) !== '') {
        $busca = trim($_GET['busca']);
        $termo = "%" . $busca . "%";

        $sql = "SELECT 
                    matriculas.id AS id,
                    matriculas.data_cadastro AS data,
                    alunos.nome AS nome_aluno,
                    cursos.nome_curso AS nome_curso
                FROM matriculas
                INNER JOIN alunos ON matriculas.aluno_id = alunos.id
                INNER JOIN cursos ON matriculas.curso_id = cursos.id 
                WHERE matriculas.id LIKE ?
                OR matriculas.data_cadastro LIKE ?
                OR alunos.nome LIKE ?
                OR cursos.nome_curso LIKE ?";

        $stmt = $con->prepare($sql);
        
        $stmt->bind_param("ssss", $termo, $termo, $termo, $termo);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $sql = "SELECT 
                    matriculas.id AS id,
                    matriculas.data_cadastro AS data,
                    alunos.nome AS nome_aluno,
                    cursos.nome_curso AS nome_curso
                FROM matriculas
                INNER JOIN alunos ON matriculas.aluno_id = alunos.id
                INNER JOIN cursos ON matriculas.curso_id = cursos.id";
                
        $result = $con->query($sql);
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matrículas</title>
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
            width: fit-content;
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
            color:##7d78cf;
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
        .busca{
            margin-bottom:25px;
        }

        .busca form{
            display:flex;
            gap:10px;
            align-items:center;
        }

        .busca input{
            width:350px;
            padding:10px 15px;
            border:1px solid #ccc;
            border-radius:8px;
            font-size:16px;
            transition:.3s;
        }

        .busca input:focus{
            outline:none;
            border-color:##7d78cf;
            box-shadow:0 0 6px rgba(37,99,235,.3);
        }

        .busca button{
            background:#7d78cf;
            color:white;
            border:none;
            padding:10px 18px;
            border-radius:8px;
            cursor:pointer;
            transition:.3s;
            font-size:15px;
        }

        .busca button:hover{
            background:#7d78cf;
        }

        .limpar{
            text-decoration:none;
            background:#6b7280;
            color:white;
            padding:10px 18px;
            border-radius:8px;
            transition:.3s;
        }

        .limpar:hover{
            background:#4b5563;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th{
            background:#7d78cf;
            color:#fff;
            padding:12px;
            text-align:center;
        }

        td{
            padding:12px;
            border-bottom:1px solid #ddd;
            text-align: center;
        }
        td a {
            text-decoration: none;
            transition: all .3s;
        }
        td a:hover {
            transition: all .3s;
            transform: scale(1.1);
        }

        tr:hover{
            background:#f8fafc;
        }
    </style>
</head>
<body>

    <div class="container">
        <a href="../../index.php" class="voltar">← Voltar</a>
        <h1>Lista de matriculas</h1>
        <div class="busca">
            <form method="GET">
                <input
                    type="text"
                    name="busca"
                    placeholder="Buscar por nome, curso ou data"
                    value="<?= $_GET['busca'] ?? '' ?>"
                >

                <button type="submit">🔍 Buscar</button>

                <?php if(!empty($_GET['busca'])): ?>
                    <a href="listar.php" class="limpar">Limpar</a>
                <?php endif; ?>
            </form>
        </div>
        <table>
            <tr>
                <th>id</th>
                <th>Aluno</th>
                <th>Curso</th>
                <th>Data Matrícula</th>
                <th>Ações</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($row['nome_aluno'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($row['nome_curso'], ENT_QUOTES, 'UTF-8') ?></td>
    
                    <td><?= date('d/m/Y H:i:s', strtotime($row['data'])) ?></td>
                    <td>
                        <a href="editar.php?id=<?= $row['id'] ?>">✏️</a>
                        <a href="../controller/deletar.php?id=<?= $row['id'] ?>">🗑️</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>

</body>
</html>