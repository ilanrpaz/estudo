<<?php
include "conexao.php";

if (!isset($_GET['id'])) {
    header("Location: torneio.php"); 
    exit();
}

$id_torneio = intval($_GET['id']); 

$res = $conn->query("SELECT * FROM torneios WHERE id = $id_torneio");
$torneio = $res->fetch_assoc();

$res_total = $conn->query("SELECT COUNT(*) as total FROM partidas WHERE torneio_id = $id_torneio");
$total_jogos = $res_total->fetch_assoc()['total'];

$res_times = $conn->query("SELECT DISTINCT time_nome FROM (
    SELECT time_casa AS time_nome FROM partidas WHERE torneio_id = $id_torneio
    UNION
    SELECT time_fora AS time_nome FROM partidas WHERE torneio_id = $id_torneio
) as competidores ORDER BY time_nome ASC");

$jogos = $conn->query("SELECT * FROM partidas WHERE torneio_id = $id_torneio ORDER BY data_jogo ASC");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Visualizar Torneio</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; display: flex; flex-direction: column; align-items: center; background: #f4f7f6; padding: 20px; }
        .box { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); width: 100%; max-width: 800px; }
        
        /* Estilo dos Cards de Resumo */
        .resumo-container { display: flex; gap: 15px; margin: 20px 0; }
        .card-estatistica { flex: 1; padding: 15px; border-radius: 8px; border: 1px solid #eee; }
        .card-preto { background: #000; color: #fff; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border-bottom: 1px solid #eee; padding: 12px; text-align: left; }
        th { background: #f8f9fa; color: #666; font-size: 0.9rem; }
        .voltar { text-decoration: none; color: #666; font-size: 0.9rem; margin-bottom: 10px; display: inline-block; }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>
    
    <div class="box">
        <a href="torneio.php" class="voltar">← Voltar para lista</a>
        <h1>🏆 Torneio: <?php echo $torneio['nome']; ?></h1>

        <div class="resumo-container">
            <div class="card-estatistica card-preto">
                <small>Total de Partidas</small>
                <div style="font-size: 1.5rem; font-weight: bold;"><?php echo $total_jogos; ?></div>
            </div>
            <div class="card-estatistica">
                <small>Times Participantes</small>
                <div style="font-size: 0.9rem; margin-top: 5px;">
                    <?php 
                    $nomes = [];
                    while($t = $res_times->fetch_assoc()) $nomes[] = $t['time_nome'];
                    echo count($nomes) > 0 ? implode(", ", $nomes) : "Nenhum time ainda";
                    ?>
                </div>
            </div>
        </div>
        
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
                        <td><strong><?php echo date('d/m', strtotime($j['data_jogo'])); ?></strong></td>
                        <td><?php echo $j['time_casa']; ?> <span style="color: #ccc;">x</span> <?php echo $j['time_fora']; ?></td>
                        <td><?php echo $j['gols_casa']; ?> - <?php echo $j['gols_fora']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="3" style="text-align:center; padding: 30px; color: #999;">Nenhum jogo agendado para este torneio.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>