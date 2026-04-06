<?php
$host = '127.0.0.1';
$usuario = 'root';
$senha = 'Mysql'; 
$banco = 'estudo_jogadores';

$conn = new mysqli($host, $usuario, $senha);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$conn->query("CREATE DATABASE IF NOT EXISTS $banco");
$conn->select_db($banco); 


$conn->query("CREATE TABLE IF NOT EXISTS jogadores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    time VARCHAR(100) DEFAULT 'Sem Time'
)");


$conn->query("CREATE TABLE IF NOT EXISTS time (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    logo_url VARCHAR(255)
)");

$conn->query("CREATE TABLE IF NOT EXISTS torneios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    data_criacao DATETIME DEFAULT CURRENT_TIMESTAMP
)");

$sql_partidas = "CREATE TABLE IF NOT EXISTS partidas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    time_casa VARCHAR(100),
    time_fora VARCHAR(100),
    gols_casa INT DEFAULT 0,
    gols_fora INT DEFAULT 0,
    data_jogo DATETIME,
    torneio_id INT NULL
)";
$conn->query($sql_partidas);
?>