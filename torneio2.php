<?php
include "conexao.php";

if (!isset($_GET['id'])) {
    header("Location: torneio.php"); 
    exit();
}

$id_torneio = $_GET['id'];

$res = $conn->query("SELECT * FROM torneios WHERE id = $id_torneio");
$torneio = $res->fetch_assoc();

$jogos = $conn->query("SELECT * FROM partidas WHERE torneio_id = $id_torneio ORDER BY data_jogo ASC");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Visualizar Torneio</title>
    <style>
        body { font-family: sans-serif; display: flex; flex-direction: column; align-items: center; padding: 20px; }
        .box { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 600px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border-bottom: 1px solid #eee; padding: 12px; text-align: left; }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>
    
    <div class="box">
        <a href="torneio.php">← Voltar</a>
        <h1>🏆 Torneio: <?php echo $torneio['nome']; ?></h1>
        
        <table>
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Jogo</th>
                    <th>Placar</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($jogos->num_rows > 0): ?>
                    <?php while($j = $jogos->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo date('d/m', strtotime($j['data_jogo'])); ?></td>
                        <td><?php echo $j['time_casa']; ?> x <?php echo $j['time_fora']; ?></td>
                        <td><?php echo $j['gols_casa']; ?> - <?php echo $j['gols_fora']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="3">Nenhum jogo neste torneio ainda.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>