<?php
$host = '127.0.0.1:3306';
$usuario = 'root';
$senha = 'Mysql'; 
$banco = 'estudo_jogadores';

$conn = new mysqli($host, $usuario, $senha);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
} ?>