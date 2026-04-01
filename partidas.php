<?php
include 'conexao.php';

if(isset($_POST['btn_enviar'])){
    $casa = $_POST['time_casa'];
    $fora = $_POST['time_fora'];
    $gc   = $_POST['gols_casa'];
    $gf   = $_POST['gols_fora'];
    $data = $_POST['data_jogo'];

    if($casa != $fora){
        $conn->query("INSERT INTO partidas (time_casa, time_fora, gols_casa, gols_fora, data_jogo) 
                      VALUES ('$casa', '$fora', '$gc', '$gf', '$data')");
        header("location: partidas.php");
    } else {
        echo "<script>alert('Selecione times diferentes!');</script>";
    }
}

$times = $conn->query("SELECT nome FROM time ORDER BY nome ASC");
$jogos = $conn->query("SELECT * FROM partidas ORDER BY data_jogo DESC");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Partidas</title>
    <style>
        body { font-family: sans-serif; display: flex; flex-direction: center; align-items: center; flex-direction: column; background: #f0f2f5; }
        .box { background: white; padding: 20px; border-radius: 8px; width: 400px; margin-top: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        select, input, button { width: 100%; padding: 10px; margin: 5px 0; }
        button { background: #2c3e50; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>
    <div class="box">
        <form method="POST">
            <h2>⚔️ Nova Partida</h2>
            <select name="time_casa" required>
                <option value="">Time Casa</option>
                <?php while($t = $times->fetch_assoc()) echo "<option value='".$t['nome']."'>".$t['nome']."</option>"; ?>
            </select>
            <input type="number" name="gols_casa" value="0">
            <input type="number" name="gols_fora" value="0">
            <select name="time_fora" required>
                <option value="">Time Fora</option>
                <?php $times->data_seek(0); while($t = $times->fetch_assoc()) echo "<option value='".$t['nome']."'>".$t['nome']."</option>"; ?>
            </select>
            <input type="date" name="data_jogo" required>
            <button type="submit" name="btn_enviar">Salvar Partida</button>
        </form>
    </div>
</body>
</html>