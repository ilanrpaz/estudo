<?php
include "conexao.php";

$id = intval($_GET['id']);

$sql = "SELECT p.*, t.nome as nome_torneio 
        FROM partidas p 
        LEFT JOIN torneios t ON p.torneio_id = t.id 
        WHERE p.id = $id";
$dados = $conn->query($sql)->fetch_assoc();

if (isset($_POST['btn_resultado'])) {
    $g_casa = intval($_POST['gols_casa']);
    $g_fora = intval($_POST['gols_fora']);
    
    $conn->query("UPDATE partidas SET gols_casa = $g_casa, gols_fora = $g_fora WHERE id = $id");
    header("Location: detalhes_partida.php?id=$id&sucesso=1");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Ficha da Partida</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; padding: 20px; display: flex; flex-direction: column; align-items: center; }
        .ficha { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 700px; }
        .placar-area { display: flex; justify-content: space-around; align-items: center; margin: 20px 0; padding: 20px; background: #2c3e50; color: white; border-radius: 10px; }
        .time-nome { font-size: 1.5rem; font-weight: bold; width: 40%; text-align: center; }
        .gols-input { width: 60px; font-size: 2rem; text-align: center; border-radius: 5px; border: none; padding: 5px; }
        .info-extra { margin-top: 20px; border-top: 1px solid #eee; padding-top: 20px; }
        .arbitragem { background: #fff3cd; padding: 15px; border-radius: 8px; margin-top: 10px; border: 1px solid #ffeeba; }
        .btn-salvar { background: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; width: 100%; margin-top: 15px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="ficha">
        <a href="torneio2.php?id=<?php echo $dados['torneio_id']; ?>" style="text-decoration:none; color:#666;">← Voltar ao Torneio</a>
        
        <div style="text-align: center; margin-top: 10px;">
            <small><?php echo $dados['nome_torneio'] ?: 'Amistoso'; ?></small>
            <h2>Súmula da Partida</h2>
        </div>

        <form method="POST">
            <div class="placar-area">
                <div class="time-nome"><?php echo $dados['time_casa']; ?></div>
                <input type="number" name="gols_casa" class="gols-input" value="<?php echo $dados['gols_casa']; ?>">
                <span style="font-size: 1.5rem;">X</span>
                <input type="number" name="gols_fora" class="gols-input" value="<?php echo $dados['gols_fora']; ?>">
                <div class="time-nome"><?php echo $dados['time_fora']; ?></div>
            </div>
            <button type="submit" name="btn_resultado" class="btn-salvar">ATUALIZAR PLACAR MANUAL</button>
        </form>

        <div class="info-extra">
            <h3>🏁 Equipe de Arbitragem</h3>
            <div class="arbitragem">
                <p><strong>Árbitro Central:</strong> <?php echo $dados['arbitro'] ?: 'Não definido'; ?></p>
                <p><strong>Assistente 1:</strong> <?php echo $dados['bandeirinha1'] ?: 'Não definido'; ?></p>
                <p><strong>Assistente 2:</strong> <?php echo $dados['bandeirinha2'] ?: 'Não definido'; ?></p>
            </div>
        </div>

        <div style="margin-top: 20px; text-align: center;">
            <p>📅 <strong>Data:</strong> <?php echo date('d/m/Y H:i', strtotime($dados['data_jogo'])); ?></p>
        </div>
    </div>
</body>
</html>