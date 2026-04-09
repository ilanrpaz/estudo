<?php
include "conexao.php";

$id = intval($_GET['id']);
$dados = $conn->query("SELECT * FROM partidas WHERE id = $id")->fetch_assoc();

if (isset($_POST['btn_atualizar'])) {
    $casa = $_POST["time_casa"];
    $fora = $_POST["time_fora"];
    $data_completa = $_POST["data_dia"] . " " . $_POST["data_hora"];
    $torneio = !empty($_POST["torneio_id"]) ? $_POST["torneio_id"] : "NULL";
    $arbitro = $_POST["arbitro"];
    $b1 = $_POST["bandeirinha1"];
    $b2 = $_POST["bandeirinha2"];

    $sql = "UPDATE partidas SET 
            time_casa = '$casa', 
            time_fora = '$fora', 
            data_jogo = '$data_completa', 
            torneio_id = $torneio,
            arbitro = '$arbitro',
            bandeirinha1 = '$b1',
            bandeirinha2 = '$b2'
            WHERE id = $id";
    
    if ($conn->query($sql)) {
        header("Location: partidas.php?editado=1");
        exit();
    }
}
$times = $conn->query("SELECT nome FROM time ORDER BY nome ASC");
$torneios = $conn->query("SELECT * FROM torneios ORDER BY nome ASC");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Partida</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; display: flex; justify-content: center; background: #f4f7f6; padding: 50px; }
        .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 100%; max-width: 500px; }
        .campo { margin-bottom: 15px; display: flex; flex-direction: column; }
        label { font-weight: bold; font-size: 0.9rem; color: #333; }
        input, select, button { padding: 10px; margin-top: 5px; border-radius: 6px; border: 1px solid #ddd; }
        button { background: #000; color: #fff; font-weight: bold; cursor: pointer; border: none; margin-top: 20px; }
        .sessao-titulo { margin-top: 20px; margin-bottom: 10px; padding-bottom: 5px; border-bottom: 1px solid #eee; font-size: 1rem; color: #666; }
    </style>
</head>
<body>
    <div class="card">
        <h2>✏️ Editar Confronto</h2>
        <form method="POST">
            <div class="campo">
                <label>Mandante</label>
                <select name="time_casa">
                    <?php while($t = $times->fetch_assoc()): ?>
                        <option value="<?php echo $t['nome']; ?>" <?php if($t['nome'] == $dados['time_casa']) echo 'selected'; ?>>
                            <?php echo $t['nome']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="campo">
                <label>Visitante</label>
                <?php $times->data_seek(0); ?>
                <select name="time_fora">
                    <?php while($t = $times->fetch_assoc()): ?>
                        <option value="<?php echo $t['nome']; ?>" <?php if($t['nome'] == $dados['time_fora']) echo 'selected'; ?>>
                            <?php echo $t['nome']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div style="display: flex; gap: 10px;">
                <div class="campo" style="flex: 1;">
                    <label>Data</label>
                    <input type="date" name="data_dia" value="<?php echo date('Y-m-d', strtotime($dados['data_jogo'])); ?>">
                </div>
                <div class="campo" style="flex: 1;">
                    <label>Horário</label>
                    <input type="time" name="data_hora" value="<?php echo date('H:i', strtotime($dados['data_jogo'])); ?>">
                </div>
            </div>

            <div class="campo">
                <label>Competição</label>
                <select name="torneio_id">
                    <option value="">Amistoso</option>
                    <?php while($tor = $torneios->fetch_assoc()): ?>
                        <option value="<?php echo $tor['id']; ?>" <?php if($tor['id'] == $dados['torneio_id']) echo 'selected'; ?>>
                            🏆 <?php echo $tor['nome']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="sessao-titulo">👨‍⚖️ Arbitragem</div>
            
            <div class="campo">
                <label>Árbitro Central</label>
                <input type="text" name="arbitro" placeholder="Nome do Juiz" value="<?php echo $dados['arbitro']; ?>">
            </div>

            <div style="display: flex; gap: 10px;">
                <div class="campo" style="flex: 1;">
                    <label>Assistente 1</label>
                    <input type="text" name="bandeirinha1" placeholder="Bandeirinha" value="<?php echo $dados['bandeirinha1']; ?>">
                </div>
                <div class="campo" style="flex: 1;">
                    <label>Assistente 2</label>
                    <input type="text" name="bandeirinha2" placeholder="Bandeirinha" value="<?php echo $dados['bandeirinha2']; ?>">
                </div>
            </div>

            <button type="submit" name="btn_atualizar">SALVAR ALTERAÇÕES</button>
            <a href="partidas.php" style="display:block; text-align:center; margin-top: 15px; color: #666; text-decoration: none;">Cancelar</a>
        </form>
    </div>
</body>
</html>