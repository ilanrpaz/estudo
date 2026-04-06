<?php
include "conexao.php";

if (isset($_GET['excluir'])) {
    $id_excluir = $_GET['excluir'];
    $conn->query("DELETE FROM partidas WHERE id = $id_excluir");
    header("Location: partidas.php");
    exit();
}


if (isset($_POST["btn_agendar"])) {
    $casa = $_POST["time_casa"];
    $fora = $_POST["time_fora"];

    $data_completa = $_POST["data_dia"] . " " . $_POST["data_hora"];
    $torneio = !empty($_POST["torneio_id"]) ? $_POST["torneio_id"] : "NULL";

    if ($casa != $fora) {
        $sql = "INSERT INTO partidas (time_casa, time_fora, data_jogo, gols_casa, gols_fora, torneio_id) 
                VALUES ('$casa', '$fora', '$data_completa', 0, 0, $torneio)";
        
        if ($conn->query($sql)) {
            header("Location: partidas.php?agendado=1");
            exit();
        }
    }
}

$times = $conn->query("SELECT nome FROM time ORDER BY nome ASC");
$torneios = $conn->query("SELECT * FROM torneios ORDER BY nome ASC");

$proximos_jogos = $conn->query("SELECT p.*, t.nome as nome_torneio 
                                FROM partidas p 
                                LEFT JOIN torneios t ON p.torneio_id = t.id 
                                ORDER BY data_jogo ASC");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Agendar Partida</title>
    <style>
        :root { --bg: #ffffff; --primary: #000000; --border: #e5e7eb; }
        body { font-family: 'Segoe UI', sans-serif; display: flex; flex-direction: column; align-items: center; }
        .container { width: 90%; max-width: 900px; padding: 20px; }
        .card { background: #fff; padding: 30px; border: 1px solid var(--border); border-radius: 12px; margin-bottom: 30px; }
        .grid-campos { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 15px; border-bottom: 1px solid #eee; text-align: left; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 0.7rem; font-weight: bold; text-transform: uppercase; }
        .amistoso { background: #e5e7eb; color: #666; }
        .torneio { background: #000; color: #fff; }
        .btn-excluir { color: red; text-decoration: none; font-weight: bold; font-size: 1.2rem; }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="container">
        <div class="card">
            <h1>📅 Agendar Confronto</h1>
            <form method="POST">
                <div class="grid-campos">
                    <div class="campo">
                        <label>Mandante</label>
                        <select name="time_casa" required>
                            <?php $times->data_seek(0); while($t = $times->fetch_assoc()) echo "<option value='".$t['nome']."'>".$t['nome']."</option>"; ?>
                        </select>
                    </div>
                    <div class="campo">
                        <label>Visitante</label>
                        <select name="time_fora" required>
                            <?php $times->data_seek(0); while($t = $times->fetch_assoc()) echo "<option value='".$t['nome']."'>".$t['nome']."</option>"; ?>
                        </select>
                    </div>
                </div>

                <div class="grid-campos" style="margin-top:15px;">
                    <div class="campo">
                        <label>Data</label>
                        <input type="date" name="data_dia" required>
                    </div>
                    <div class="campo">
                        <label>Horário</label>
                        <input type="time" name="data_hora" required>
                    </div>
                </div>

                <div class="campo" style="margin-top:15px;">
                    <label>Tipo de Competição</label>
                    <select name="torneio_id">
                        <option value="">Amistoso (Nenhum campeonato)</option>
                        <?php while($tor = $torneios->fetch_assoc()) echo "<option value='".$tor['id']."'>🏆 ".$tor['nome']."</option>"; ?>
                    </select>
                </div>

                <button type="submit" name="btn_agendar" style="background:#000; color:#fff; width:100%; padding:15px; border-radius:8px; margin-top:20px; cursor:pointer;">Confirmar Jogo</button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Hora</th>
                    <th>Confronto</th>
                    <th>Competição</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
    <?php while($jogo = $proximos_jogos->fetch_assoc()): ?>
        <?php
            $casa = $jogo['time_casa'];
            $fora = $jogo['time_fora'];

            $res_casa = $conn->query("SELECT nome FROM jogadores WHERE time = '$casa'");
            
            $res_fora = $conn->query("SELECT nome FROM jogadores WHERE time = '$fora'");
        ?>
        <tr>
            <td><strong><?php echo date('d/m/Y', strtotime($jogo['data_jogo'])); ?></strong></td>
            <td><?php echo date('H:i', strtotime($jogo['data_jogo'])); ?></td>
            
            <td>
                <div style="display: flex; gap: 20px; align-items: flex-start;">
                    <div style="text-align: right; flex: 1;">
                        <strong><?php echo $casa; ?></strong>
                        <ul style="list-style: none; padding: 0; margin-top: 5px; font-size: 0.8rem; color: #666;">
                            <?php while($p = $res_casa->fetch_assoc()) echo "<li>".$p['nome']."</li>"; ?>
                        </ul>
                    </div>

                    <span style="color:#999; font-weight: bold; margin-top: 2px;">X</span>

                    <div style="text-align: left; flex: 1;">
                        <strong><?php echo $fora; ?></strong>
                        <ul style="list-style: none; padding: 0; margin-top: 5px; font-size: 0.8rem; color: #666;">
                            <?php while($p = $res_fora->fetch_assoc()) echo "<li>".$p['nome']."</li>"; ?>
                        </ul>
                    </div>
                </div>
            </td>

            <td>
                <?php if($jogo['nome_torneio']): ?>
                    <span class="badge torneio">🏆 <?php echo $jogo['nome_torneio']; ?></span>
                <?php else: ?>
                    <span class="badge amistoso">Amistoso</span>
                <?php endif; ?>
            </td>
            <td>
                <a href="?excluir=<?php echo $jogo['id']; ?>" class="btn-excluir" onclick="return confirm('Excluir partida?')">❌</a>
            </td>
        </tr>
    <?php endwhile; ?>
</tbody>
        </table>
    </div>
</body>
</html>