<<?php
include "conexao.php";

if (isset($_POST['gerar_chaves'])) {
    $times_array = [];
    $res_times->data_seek(0); 
    while($t = $res_times->fetch_assoc()) {
        $times_array[] = $t['time_nome'];
    }

    
    shuffle($times_array);


    for ($i = 0; $i < count($times_array); $i += 2) {
        if (isset($times_array[$i+1])) {
            $casa = $times_array[$i];
            $fora = $times_array[$i+1];
            $data_fake = date('Y-m-d H:i:s'); 
            
            $conn->query("INSERT INTO partidas (time_casa, time_fora, data_jogo, torneio_id) 
                          VALUES ('$casa', '$fora', '$data_fake', $id_torneio)");
        }
    }
    header("Location: torneio2.php?id=$id_torneio");
    exit();
}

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
        
		<?php if ($torneio['formato'] == 'mata_mata' && $total_jogos == 0): ?>
    <div style="background: #fff3cd; padding: 20px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #ffeeba;">
        <p><strong>Configuração de Mata-Mata:</strong> Os times já foram inscritos, agora você pode gerar os confrontos iniciais automaticamente.</p>
        <form method="POST">
            <button type="submit" name="gerar_chaves" style="background: #856404; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">
                🎲 SORTEAR E GERAR CONFRONTOS
            </button>
        </form>
    </div>
<?php endif; ?>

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