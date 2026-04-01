<?php
include 'conexao.php';


if(isset($_POST['btn_simular'])){
    $casa = $_POST['time_casa'];
    $fora = $_POST['time_fora'];
    $data = date('Y-m-d'); 

    if($casa != $fora){
        
        $gc = rand(0, 5); 
        $gf = rand(0, 4);

        $sql = "INSERT INTO partidas (time_casa, time_fora, gols_casa, gols_fora, data_jogo) 
                VALUES ('$casa', '$fora', $gc, $gf, '$data')";
        
        if($conn->query($sql)){
            
            echo "<script>alert('FIM DE JOGO! $casa $gc x $gf $fora');</script>";
        }
    } else {
        echo "<script>alert('Escolha times diferentes!');</script>";
    }
}

$times = $conn->query("SELECT nome FROM time ORDER BY nome ASC");
$jogos = $conn->query("SELECT * FROM partidas ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Simulador de Jogos</title>
    <style>
    :root {
        --bg: #ffffff;
        --text: #1a1a1a;
        --primary: #000000;
        --border: #e5e7eb;
        --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    body { 
        font-family: 'Segoe UI', system-ui, sans-serif; 
        background-color: var(--bg); 
        color: var(--text); 
        margin: 0; padding: 40px; 
        display: flex; flex-direction: column; align-items: center; 
    }


    .simulador { 
        background: #fff; 
        padding: 40px; 
        border-radius: 12px;
        border: 1px solid var(--border);
        box-shadow: var(--shadow);
        width: 100%;
        max-width: 500px;
        text-align: center;
        margin-bottom: 40px;
    }

    h1 { font-size: 1.4rem; font-weight: 800; text-transform: uppercase; margin-bottom: 25px; }


    select, button { 
        width: 100%; padding: 14px; 
        margin: 10px 0; 
        border-radius: 8px; 
        font-size: 1rem; 
        box-sizing: border-box;
    }

    select { border: 1px solid var(--border); background: #f9fafb; font-weight: 600; }

    button { 
        background: var(--primary); 
        color: #fff; border: none; 
        cursor: pointer; 
        font-weight: 700; 
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: 0.2s;
    }

    button:hover { opacity: 0.8; transform: translateY(-1px); }

    .historico { 
        width: 100%; max-width: 500px; 
        margin-top: 20px; 
        background: #fff; 
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 10px;
    }

    .placar-item { 
        border-bottom: 1px solid var(--border); 
        padding: 15px; 
        display: flex; 
        justify-content: space-between; 
        align-items: center;
        font-weight: 600;
    }

    .placar-item:last-child { border-bottom: none; }

    .gols { background: #f3f4f6; padding: 5px 12px; border-radius: 6px; font-weight: 800; }
</style>
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="simulador">
        <h1>JOGOS</h1>
        <form method="POST">
            <select name="time_casa" required>
                <option value="">Time Mandante</option>
                <?php while($t = $times->fetch_assoc()) echo "<option value='".$t['nome']."'>".$t['nome']."</option>"; ?>
            </select>

            <h2 style="margin:0;">VS</h2>

            <select name="time_fora" required>
                <option value="">Time Visitante</option>
                <?php $times->data_seek(0); while($t = $times->fetch_assoc()) echo "<option value='".$t['nome']."'>".$t['nome']."</option>"; ?>
            </select>

            <button type="submit" name="btn_simular">⚽ INICIAR PARTIDA</button>
        </form>
    </div>

    <div class="historico">
        <h3>Resultados das Partidas</h3>
        <?php while($j = $jogos->fetch_assoc()): ?>
            <div class="placar-item">
                <span><?php echo $j['time_casa']; ?></span>
                <strong><?php echo $j['gols_casa']; ?> x <?php echo $j['gols_fora']; ?></strong>
                <span><?php echo $j['time_fora']; ?></span>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>