<?php
$db_host = "localhost";
$db_usuario = "root";
$db_senha = "";
$db_nome = "estoque_local1";

$conn = new mysqli(
    $db_host,
    $db_usuario,
    $db_senha,
    $db_nome
);

if ($conn->connect_error) {
    die("Erro ao conectar ao banco de dados.");
}

$conn->set_charset("utf8mb4");
?>