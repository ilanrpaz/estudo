<?php
include "conexao.php";

$id_torneio = intval($_GET['id']);

if (isset($_POST['inscrever_time'])) {
    $nome_time = $_POST['nome_time'];
    $conn->query("INSERT INTO inscricoes (torneio_id, time_nome) VALUES ($id_torneio, '$nome_time')");
    header("Location: torneio2.php?id=$id_torneio");
    exit();
}

if (isset($_POST['gerar_chaves'])) {
    $res_inscritos = $conn->query("SELECT time_nome FROM inscricoes WHERE torneio_id = $id_torneio");
    $times_array = [];	
    while($row = $res_inscritos->fetch_assoc()) { $times_array[] = $row['time_nome']; }

    shuffle($times_array);

    for ($i = 0; $i < count($times_array); $i += 2) {
        if (isset($times_array[$i+1])) {
            $casa = $times_array[$i];
            $fora = $times_array[$i+1];
            $data_jogo = date('Y-m-d H:i:s');
            $conn->query("INSERT INTO partidas (time_casa, time_fora, data_jogo, torneio_id) VALUES ('$casa', '$fora', '$data_jogo', $id_torneio)");
        }
    }
    header("Location: torneio2.php?id=$id_torneio");
    exit();
}

$torneio = $conn->query("SELECT * FROM torneios WHERE id = $id_torneio")->fetch_assoc();
$times_disponiveis = $conn->query("SELECT nome FROM time ORDER BY nome ASC");
$times_inscritos = $conn->query("SELECT * FROM inscricoes WHERE torneio_id = $id_torneio");
$jogos = $conn->query("SELECT * FROM partidas WHERE torneio_id = $id_torneio ORDER BY id ASC");
$total_jogos = $jogos->num_rows;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Torneio</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; display: flex; flex-direction: column; align-items: center; padding: 20px; }
        .box { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 100%; max-width: 800px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px; }
        .card-p { background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px solid #ddd; }
        select, button { width: 100%; padding: 10px; border-radius: 6px; margin-top: 5px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        .btn-sorteio { background: #000; color: #fff; font-weight: bold; border: none; margin-top: 20px; padding: 15px; }
        .link-confronto { text-decoration: none; color: inherit; }
        .link-confronto:hover { color: blue; }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>
    
    <div class="box">
        <a href="torneio.php" style="text-decoration:none; color:#666;">← Voltar</a>
        <h1>🏆 <?php echo $torneio['nome']; ?> (<?php echo str_replace('_', ' ', $torneio['formato']); ?>)</h1>

        <?php if ($total_jogos == 0): ?>
        <div class="grid">
            <div class="card-p">
                <h3>1. Inscrever Times</h3>
                <form method="POST">
                    <select name="nome_time">
                        <?php while($t = $times_disponiveis->fetch_assoc()) echo "<option value='".$t['nome']."'>".$t['nome']."</option>"; ?>
                    </select>
                    <button type="submit" name="inscrever_time" style="background:#28a745; color:white; border:none;">ADICIONAR AO TORNEIO</button>
                </form>
            </div>

            <div class="card-p">
                <h3>Times Inscritos (<?php echo $times_inscritos->num_rows; ?>)</h3>
                <ul style="font-size: 0.9rem;">
                    <?php while($ti = $times_inscritos->fetch_assoc()) echo "<li>".$ti['time_nome']."</li>"; ?>
                </ul>
            </div>
        </div>

        <?php if ($times_inscritos->num_rows >= 2): ?>
            <form method="POST">
                <button type="submit" name="gerar_chaves" class="btn-sorteio">🎲 REALIZAR SORTEIO E GERAR JOGOS</button>
            </form>
        <?php endif; ?>

        <?php else: ?>
            <h3>📅 Tabela de Jogos</h3>
            <div style="background: #eee; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-weight: bold;">
                📊 Total de partidas: <?php echo $total_jogos; ?> Confrontos gerados.
            </div>
            <table>
                <thead><tr><th>Data</th><th>Confronto</th><th>Placar</th></tr></thead>
                <tbody>
                    <?php while($j = $jogos->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo date('d/m', strtotime($j['data_jogo'])); ?></td>
                        <td>
                            <a href="detalhes_partida.php?id=<?php echo $j['id']; ?>" class="link-confronto">
                                <strong><?php echo $j['time_casa']; ?></strong> x <strong><?php echo $j['time_fora']; ?></strong>
                                <br><small style="color: #999;">(Ver detalhes)</small>
                            </a>
                        </td>
                        <td><?php echo $j['gols_casa']; ?> - <?php echo $j['gols_fora']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>