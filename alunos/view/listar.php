<?php
    require_once "../../conexao.php";

    if(isset($_GET['busca'])) {
        $busca = $_GET['busca'];
        $termo = "%".$busca."%";
        $ativoFiltro = null;

        if (strtolower($busca) === "ativo") {
            $ativoFiltro = 1;
        } elseif (strtolower($busca) === "inativo") {
            $ativoFiltro = 0;
        }
        $query = "SELECT * FROM alunos WHERE nome LIKE ? or
                                            email LIKE ? or
                                            DATE_FORMAT(data_nascimento, '%d/%m/%Y') LIKE ? or
                                            telefone LIKE ? or
                                            mensalidade LIKE ? or
                                            DATE_FORMAT(data_matricula, '%d/%m/%Y') LIKE ? or
                                            ativo LIKE ?";
        $stmt = $con->prepare($query);
        $stmt->bind_param("sssssss", $termo, $termo, $termo, $termo, $termo, $termo, $ativoFiltro);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
    } else {
        $query = "SELECT * FROM alunos";
        $result = $con->query($query);
    }

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Alunos</title>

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
            background:#2563eb;
            color:#fff;
            padding:12px;
            text-align:left;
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

        <h1>Lista de Alunos</h1>
        <div class="busca">
            <form action="" method="GET">
                <input
                    type="text"
                    name="busca"
                    placeholder="Buscar por nome, e-mail ou telefone..."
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
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Data Nascimento</th>
                    <th>Telefone</th>
                    <th>Mensalidade</th>
                    <th>Data Matrícula</th>
                    <th>Ativo</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['nome'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= date('d/m/Y', strtotime($row['data_nascimento'])) ?></td>
                        <td><?= htmlspecialchars($row['telefone'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($row['mensalidade'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($row['data_matricula'])) ?></td>
                        <?php
                        if($row['ativo'] == 1) {
                            echo '<td class="green">Ativo</td>';
                        } else {
                            echo '<td class="danger">Inativo</td>';
                        }
                        ?>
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