<?php
$host = '127.0.0.1';
$usuario = 'root';
$senha = 'Mysql'; 
$banco = 'estudo_jogadores';

$conn = new mysqli($host, $usuario, $senha);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$sql_banc = "CREATE DATABASE IF NOT EXISTS $banco"; 
$conn->query($sql_banc);

$conn->select_db($banco); 

$sql_tabela = "CREATE TABLE IF NOT EXISTS jogadores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    time VARCHAR(100) DEFAULT 'Sem Time'
)";
$conn->query($sql_tabela);
?>