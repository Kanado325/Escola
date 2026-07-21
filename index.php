<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Acadêmico</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body{
            background:#f4f6f9;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .container{
            background:#fff;
            padding:40px;
            border-radius:12px;
            box-shadow:0 4px 12px rgba(0,0,0,.1);
            width:400px;
            text-align:center;
        }

        h1{
            margin-bottom:30px;
            color:#333;
        }

        .menu{
            display:flex;
            flex-direction:column;
            gap:15px;
        }

        .menu a{
            text-decoration:none;
            background:#2563eb;
            color:#fff;
            padding:15px;
            border-radius:8px;
            font-weight:bold;
            transition:.3s;
        }

        .menu a:hover{
            background:#1d4ed8;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Sistema Acadêmico</h1>

        <div class="menu">
            <a href="alunos/view/listar.php">📚 Listar Alunos</a>
            <a href="alunos/view/cadastrar.php">📚 Cadastrar Alunos</a>
            <br>

            <a href="cursos/view/listar.php">🎓 Listar Cursos</a>
            <a href="cursos/view/cadastrar.php">🎓 Cadastrar Cursos</a>
            <br>

            <a href="matricula/view/listar.php">📓 Listar Matrícula</a>
            <a href="matricula/view/cadastrar.php">📓 Cadastrar Matrícula</a>
        </div>
    </div>

</body>
</html>