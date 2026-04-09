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
        .ficha { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 100%; max-width: 700px; }
        .placar-area { 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            margin: 30px 0; 
            gap: 20px;
        }
        
        .time-nome { 
            font-size: 1.6rem; 
            font-weight: bold; 
            color: #000; 
            flex: 1;
            text-align: center;
        }
        
        .gols-input { 
            width: 65px; 
            height: 60px;
            font-size: 2rem; 
            text-align: center; 
            border-radius: 8px; 
            border: 1px solid #ccc; 
            padding: 5px; 
            background: #fff;
            color: #000;
        }

        .x-divisor { font-size: 1.2rem; font-weight: bold; color: #666; }

        .info-extra { margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px; }
        
        .arbitragem { 
            background: #f9f9f9; 
            padding: 15px; 
            border-radius: 8px; 
            margin-top: 10px; 
            border: 1px solid #eee; 
        }

        .btn-salvar { 
            background: #28a745; 
            color: white; 
            border: none; 
            padding: 12px; 
            border-radius: 6px; 
            cursor: pointer; 
            width: 100%; 
            margin-top: 20px; 
            font-weight: bold; 
            font-size: 1rem;
        }
        
        .voltar { text-decoration: none; color: #666; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="ficha">
        <a href="torneio2.php?id=<?php echo $dados['torneio_id']; ?>" class="voltar">← Voltar ao Torneio</a>
        
        <div style="text-align: center; margin-top: 10px;">
            <p style="margin:0; color:#888; text-transform:uppercase; font-size:0.8rem;">
                <?php echo $dados['nome_torneio'] ?: 'Partida'; ?>
            </p>
            <h2 style="margin: 5px 0; color:#000;">Súmula da Partida</h2>
        </div>

        <form method="POST">
            <div class="placar-area">
                <div class="time-nome"><?php echo $dados['time_casa']; ?></div>
                <input type="number" name="gols_casa" class="gols-input" value="<?php echo $dados['gols_casa']; ?>">
                <span class="x-divisor">X</span>
                <input type="number" name="gols_fora" class="gols-input" value="<?php echo $dados['gols_fora']; ?>">
                <div class="time-nome"><?php echo $dados['time_fora']; ?></div>
            </div>
            <button type="submit" name="btn_resultado" class="btn-salvar">SALVAR ALTERAÇÕES</button>
        </form>

        <div class="info-extra">
            <h3 style="font-size: 1.1rem; margin-bottom: 10px;">🏁 Equipe de Arbitragem</h3>
            <div class="arbitragem">
                <p><strong>Árbitro Central:</strong> <?php echo $dados['arbitro'] ?: 'A definir'; ?></p>
                <p><strong>Assistente 1:</strong> <?php echo $dados['bandeirinha1'] ?: 'A definir'; ?></p>
                <p><strong>Assistente 2:</strong> <?php echo $dados['bandeirinha2'] ?: 'A definir'; ?></p>
            </div>
        </div>

        <div style="margin-top: 20px; text-align: center; color: #999; font-size: 0.85rem;">
            📅 Data: <?php echo date('d/m/Y H:i', strtotime($dados['data_jogo'])); ?>
        </div>
    </div>
</body>
</html>