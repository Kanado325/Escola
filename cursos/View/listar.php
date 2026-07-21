<?php
require_once "../../conexao.php";
if(isset($_GET['busca'])) {
    $busca = $_GET['busca'];
    $termo = "%{$busca}%";
    $query = "SELECT * FROM cursos WHERE nome_curso LIKE ? or
                                         descricao LIKE ? or
                                         carga_horaria LIKE ? or
                                         preco_total LIKE ? or
                                         DATE_FORMAT(data_inicio, '%d/%m/%Y') LIKE ? or
                                         vagas_disponiveis LIKE ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param(
        "ssssss",
        $termo,
        $termo,
        $termo,
        $termo,
        $termo,
        $termo
    );
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
} else {
    $query = "SELECT * FROM cursos";
    $result = $con->query($query);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Cursos</title>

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
            border-color:#2563eb;
            box-shadow:0 0 6px rgba(37,99,235,.3);
        }

        .busca button{
            background:#2563eb;
            color:white;
            border:none;
            padding:10px 18px;
            border-radius:8px;
            cursor:pointer;
            transition:.3s;
            font-size:15px;
        }

        .busca button:hover{
            background:#1d4ed8;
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
            background:#16a34a;
            color:#fff;
            padding:12px;
            text-align:left;
        }

        td{
            padding:12px;
            border-bottom:1px solid #ddd;
        }

        td a {
            text-decoration: none;
            text-align: center;
        }

        tr:hover{
            background:#f8fafc;
        }
    </style>
</head>
<body>

    <div class="container">

        <a href="../../index.php" class="voltar">← Voltar</a>

        <h1>Lista de Cursos</h1>
        <div class="busca">
            <form action="" method="GET">
                <input
                    type="text"
                    name="busca"
                    placeholder="Buscar por nome, descrição ou vagas disponíveis..."
                    value="<?= $_GET['busca'] ?? '' ?>"
                >

                <button type="submit">🔍 Buscar</button>

                <?php if(!empty($_GET['busca'])): ?>
                    <a href="listar.php" class="limpar">Limpar</a>
                <?php endif; ?>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome Curso</th>
                    <th>Descrição</th>
                    <th>Carga Horária</th>
                    <th>Preço Total</th>
                    <th>Data Início</th>
                    <th>Vagas Disponíveis</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['nome_curso'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($row['descricao'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($row['carga_horaria'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($row['preco_total'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= date('d/m/Y', strtotime($row['data_inicio'] ))?></td>
                        <td><?= htmlspecialchars($row['vagas_disponiveis'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a href="editar.php?id=<?= $row['id'] ?>">✏️</a>
                            <a href="../controller/deletar.php?id=<?= $row['id'] ?>">🗑️</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

    </div>

</body>
</html>