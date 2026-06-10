<?php

include("conexao.php");

$email = $_POST['email'];

$token = bin2hex(random_bytes(32));

$stmt = $conn->prepare(
    "UPDATE usuarios
     SET reset_token = ?
     WHERE email = ?"
);

$stmt->bind_param(
    "ss",
    $token,
    $email
);

$stmt->execute();

$link =
"http://localhost/login-system/nova_senha.php?token="
. $token;

echo "Link gerado:<br><br>";
echo $link;

/*
Aqui entraria o envio por e-mail.
*/