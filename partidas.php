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
        body { font-family: 'Segoe UI', sans-serif; background: #1a1a1a; color: white; display: flex; flex-direction: column; align-items: center; }
        .simulador { background: #2c3e50; padding: 30px; border-radius: 15px; width: 500px; text-align: center; border: 2px solid #3498db; }
        select, button { width: 100%; padding: 15px; margin: 10px 0; border-radius: 8px; font-size: 16px; }
        button { background: #e74c3c; color: white; border: none; cursor: pointer; font-weight: bold; text-transform: uppercase; }
        button:hover { background: #c0392b; transform: scale(1.02); }
        .historico { width: 500px; margin-top: 20px; background: #fff; color: #333; padding: 15px; border-radius: 10px; }
        .placar-item { border-bottom: 1px solid #eee; padding: 10px; display: flex; justify-content: space-between; }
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
        <h3>Resultados Gerados</h3>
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