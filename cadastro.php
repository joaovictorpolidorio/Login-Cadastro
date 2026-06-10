<!DOCTYPE html>
<html>
<head>
    <title>Cadastro</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

<div class="container">

    <h2>🔐 Cadastrar</h2>

    <form action="salvar_usuario.php" method="POST">

        <input type="text" name="nome" placeholder="Nome" required>

        <input type="email" name="email" placeholder="E-mail" required>

        <input type="password" name="senha" placeholder="Senha" required>

        <button type="submit">
            Cadastrar
        </button>

    </form>

    <a href="login.php" class="link">
        Já tenho conta
    </a>

</div>

</body>
</html>