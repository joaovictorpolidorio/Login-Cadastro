<?php

include("conexao.php");

$token = $_POST['token'];

$senha =
password_hash(
    $_POST['senha'],
    PASSWORD_DEFAULT
);

$stmt = $conn->prepare(
    "UPDATE usuarios
     SET senha = ?,
         reset_token = NULL
     WHERE reset_token = ?"
);

$stmt->bind_param(
    "ss",
    $senha,
    $token
);

$stmt->execute();

echo "Senha alterada com sucesso!";