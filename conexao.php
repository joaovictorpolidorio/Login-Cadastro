<?php

$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "login_teste";

$conn = new mysqli($host, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die("Erro de conexão");
}