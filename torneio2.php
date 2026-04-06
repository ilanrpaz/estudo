<?php
include "conexao.php";

if (!isset($_GET['id'])) {
    header("Location: torneio.php"); 
    exit();
}

$id_torneio = $_GET['id'];

$res = $conn->query("SELECT * FROM torneios WHERE id = $id_torneio");
$torneio = $res->fetch_assoc();

$jogos = $conn->query("SELECT * FROM partidas WHERE torneio_id = $id_torneio");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Visualizar Torneio</title>
</head>
<body>
    <h1>🏆 Torneio: <?php echo $torneio['nome']; ?></h1>
    <a href="torneio.php">Voltar</a>
    
    <hr>
    
    <h3>Jogos deste Torneio:</h3>
    </body>
</html>