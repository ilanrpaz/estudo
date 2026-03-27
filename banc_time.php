<?php
$host = '127.0.0.1:3306';
$usuario = 'root';
$senha = 'Mysql'; 
$banco = 'teste'; 

$conn = new mysqli($host, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
} 
?>