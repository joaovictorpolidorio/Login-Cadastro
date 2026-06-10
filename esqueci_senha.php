<!DOCTYPE html>
<html>
<head>
    <title>Recuperar Senha</title>
</head>
<body>

<h2>Recuperar Senha</h2>

<form action="enviar_reset.php" method="POST">

    <input
        type="email"
        name="email"
        placeholder="Digite seu e-mail"
        required>

    <button type="submit">
        Enviar Link
    </button>

</form>

</body>
</html>