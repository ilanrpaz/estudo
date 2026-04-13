<?php
include "conexao.php";

$id_torneio = intval($_GET['id']);
$marcar_tudo = isset($_POST['marcar_todos_btn']);
$mensagem_erro = ""; 

if (isset($_POST['inscrever_times'])) {
    if (!empty($_POST['selecionados'])) {
        foreach ($_POST['selecionados'] as $nome_time) {
            $nome_time = $conn->real_escape_string($nome_time);
            $check = $conn->query("SELECT id FROM inscricoes WHERE torneio_id = $id_torneio AND time_nome = '$nome_time'");
            
            if ($check->num_rows == 0) {
                $conn->query("INSERT INTO inscricoes (torneio_id, time_nome) VALUES ($id_torneio, '$nome_time')");
            }
        }
    }
    header("Location: torneio2.php?id=$id_torneio");
    exit();
}

if (isset($_POST['gerar_chaves'])) {
    $res_inscritos = $conn->query("SELECT time_nome FROM inscricoes WHERE torneio_id = $id_torneio");
    $total_inscritos = $res_inscritos->num_rows;

    if ($total_inscritos % 2 != 0) {
        $mensagem_erro = "⚠️ O chaveamento exige que todos os times tenham um adversário (Número de times atual: $total_inscritos é incapaz por ser impar).";
    } else {
        $times_array = [];	
        while($row = $res_inscritos->fetch_assoc()) { $times_array[] = $row['time_nome']; }

        $total_rodadas = intval($_POST['qtd_rodadas']); 
        
        for ($r = 1; $r <= $total_rodadas; $r++) {
            shuffle($times_array);
            for ($i = 0; $i < count($times_array); $i += 2) {
                if (isset($times_array[$i+1])) {
                    $casa = $times_array[$i];
                    $fora = $times_array[$i+1];
                    $data_jogo = date('Y-m-d H:i:s');
                    $conn->query("INSERT INTO partidas (time_casa, time_fora, data_jogo, torneio_id, rodada) 
                                 VALUES ('$casa', '$fora', '$data_jogo', $id_torneio, $r)");
                }
            }
        }
        header("Location: torneio2.php?id=$id_torneio");
        exit();
    }
}
$torneio = $conn->query("SELECT * FROM torneios WHERE id = $id_torneio")->fetch_assoc();
$times_disponiveis = $conn->query("SELECT nome FROM time ORDER BY nome ASC");
$times_inscritos = $conn->query("SELECT * FROM inscricoes WHERE torneio_id = $id_torneio");
$jogos = $conn->query("SELECT * FROM partidas WHERE torneio_id = $id_torneio ORDER BY rodada ASC, id ASC");
$total_jogos = $jogos->num_rows;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Torneio - <?php echo $torneio['nome']; ?></title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; display: flex; flex-direction: column; align-items: center; padding: 20px; }
        .box { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 100%; max-width: 900px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px; }
        .card-p { background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px solid #ddd; }
    
        .erro-alerta { background: #ff7675; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; width: 100%; text-align: center; font-weight: bold; border: 2px solid #d63031; }
        
        .lista-selecao { max-height: 200px; overflow-y: auto; background: #fff; border: 1px solid #ccc; padding: 10px; border-radius: 6px; }
        .lista-selecao label { display: block; padding: 8px; border-bottom: 1px solid #eee; cursor: pointer; }
        .lista-selecao label:hover { background: #f1f2f6; }
  
        .rodada-secao { margin-top: 30px; width: 100%; }
        .rodada-header { background: #2d3436; color: white; padding: 10px 20px; border-radius: 4px; font-weight: bold; margin-bottom: 15px; }
        .jogos-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 15px; }
        .jogo-card { background: #fff; border: 1px solid #ddd; border-radius: 8px; display: flex; padding: 15px; align-items: center; text-decoration: none; color: #333; transition: 0.2s; }
        .jogo-card:hover { border-color: #999; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        
        .confronto { flex: 1; border-right: 1px solid #eee; padding-right: 15px; }
        .time-row { display: flex; justify-content: space-between; align-items: center; margin: 5px 0; }
        .gols { background: #f0f0f0; padding: 3px 10px; border-radius: 4px; font-weight: bold; min-width: 20px; text-align: center; }
        .status-box { padding-left: 15px; text-align: center; min-width: 70px; color: #666; font-size: 0.8rem; }

        button, input[type="number"] { width: 100%; padding: 12px; border-radius: 6px; margin-top: 10px; cursor: pointer; }
        .btn-registrar { background: #28a745; color: white; border: none; font-weight: bold; }
        .btn-sorteio { background: #000; color: white; border: none; font-weight: bold; }
        .btn-marcar-tudo { background: #636e72; color: white; border: none; margin-bottom: 5px; width: auto; font-size: 11px; padding: 6px 12px; }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>
    
    <div class="box">
        <?php if ($mensagem_erro): ?>
            <div class="erro-alerta"><?php echo $mensagem_erro; ?></div>
        <?php endif; ?>

        <a href="torneio.php" style="text-decoration:none; color:#666;">← Voltar</a>
        <h1>🏆 <?php echo $torneio['nome']; ?></h1>

        <?php if ($total_jogos == 0): ?>
            <div class="grid">
                <div class="card-p">
                    <h3>1. Inscrever Times</h3>
                    <form method="POST">
                        <button type="submit" name="marcar_todos_btn" class="btn-marcar-tudo">
                            <?php echo $marcar_tudo ? "DESMARCAR TUDO" : "SELECIONAR TODOS OS TIMES"; ?>
                        </button>

                        <div class="lista-selecao">
                            <?php while($t = $times_disponiveis->fetch_assoc()): ?>
                                <label>
                                    <input type="checkbox" name="selecionados[]" value="<?php echo $t['nome']; ?>" 
                                        <?php if($marcar_tudo) echo "checked"; ?>>
                                    <?php echo $t['nome']; ?>
                                </label>
                            <?php endwhile; ?>
                        </div>
                        <button type="submit" name="inscrever_times" class="btn-registrar">CONFIRMAR INSCRIÇÕES</button>
                    </form>
                </div>

                <div class="card-p">
                    <h3>Inscritos (<?php echo $times_inscritos->num_rows; ?>)</h3>
                    <ul style="max-height: 250px; overflow-y: auto;">
                        <?php while($ti = $times_inscritos->fetch_assoc()) echo "<li>".$ti['time_nome']."</li>"; ?>
                    </ul>
                </div>
            </div>

            <?php if ($times_inscritos->num_rows >= 2): ?>
                <form method="POST" style="margin-top: 30px; border-top: 2px dashed #ccc; padding-top: 20px;">
                    <h3>2. Gerar Tabela</h3>
                    <label>Quantas vezes eles se enfrentam?</label>
                    <input type="number" name="qtd_rodadas" value="1" min="1" required>
                    <button type="submit" name="gerar_chaves" class="btn-sorteio">🎲 SORTEAR CONFRONTOS</button>
                </form>
            <?php endif; ?>

        <?php else: ?>
            <?php 
            $rodada_atual = 0;
            while($j = $jogos->fetch_assoc()): 
                if($rodada_atual != $j['rodada']): 
                    if($rodada_atual != 0) echo '</div></div>'; 
                    $rodada_atual = $j['rodada'];
            ?>
                <div class="rodada-secao">
                    <div class="rodada-header">Rodada <?php echo $rodada_atual; ?></div>
                    <div class="jogos-grid">
            <?php endif; ?>

                <a href="detalhes_partida.php?id=<?php echo $j['id']; ?>" class="jogo-card">
                    <div class="confronto">
                        <div class="time-row">
                            <span><?php echo $j['time_casa']; ?></span>
                            <span class="gols"><?php echo $j['gols_casa']; ?></span>
                        </div>
                        <div class="time-row">
                            <span><?php echo $j['time_fora']; ?></span>
                            <span class="gols"><?php echo $j['gols_fora']; ?></span>
                        </div>
                    </div>
                    <div class="status-box">
                        <strong>FIM</strong><br>
                        <?php echo date('d/m', strtotime($j['data_jogo'])); ?>
                    </div>
                </a>

            <?php endwhile; ?>
            </div></div>
        <?php endif; ?>
    </div>
</body>
</html>