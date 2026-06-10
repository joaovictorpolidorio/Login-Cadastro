<?php

$token = $_GET['token'];
?>

<form action="salvar_nova_senha.php"
      method="POST">

    <input
        type="hidden"
        name="token"
        value="<?= $token ?>">

    <input
        type="password"
        name="senha"
        placeholder="Nova senha"
        required>

    <button type="submit">
        Alterar Senha
    </button>

</form>