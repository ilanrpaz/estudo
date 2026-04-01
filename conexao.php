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

$sql_partidas = "CREATE TABLE IF NOT EXISTS partidas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    time_casa VARCHAR(100),
    time_fora VARCHAR(100),
    gols_casa INT DEFAULT 0,
    gols_fora INT DEFAULT 0,
    data_jogo DATE 
)";
$conn->query($sql_partidas);
?>