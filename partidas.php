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
    <title>Teste de Erros - Partidas</title>
</head>
<body>
    <?php include 'menu.php'; ?>

    <h2>⚔️ Registrar Partida </h2>
    <form method="POST">
        <select name="time_casa">
            <?php while($t = $times->fetch_assoc()) echo "<option value='".$t['nome']."'>".$t['nome']."</option>"; ?>
        </select>
        
        <input type="number" name="gols_casa" value="0"> X <input type="number" name="gols_fora" value="0">
        
        <select name="time_fora">
            <?php 
            
            while($t = $times->fetch_assoc()) echo "<option value='".$t['nome']."'>".$t['nome']."</option>"; 
            ?>
        </select>

        <input type="date" name="data_jogo">
        
        <button type="submit" name="btn_enviar">Salvar Partida</button>
    </form>
</body>
</html>