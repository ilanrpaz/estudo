<?php

include "conexao.php";

if (isset($_GET['excluir'])) {
    $id_excluir = intval($_GET['excluir']); 
    $conn->query("DELETE FROM partidas WHERE id = $id_excluir");
    header("Location: partidas.php");
    exit();
}

if (isset($_POST["btn_agendar"])) {
    $casa = $_POST["time_casa"];
    $fora = $_POST["time_fora"];
    $data_completa = $_POST["data_dia"] . " " . $_POST["data_hora"];
    $torneio = !empty($_POST["torneio_id"]) ? $_POST["torneio_id"] : "NULL";
    
    $arbitro = $_POST["arbitro"];
    $b1 = $_POST["bandeirinha1"];
    $b2 = $_POST["bandeirinha2"];

    if ($casa != $fora) {
        $sql = "INSERT INTO partidas (time_casa, time_fora, data_jogo, gols_casa, gols_fora, torneio_id, arbitro, bandeirinha1, bandeirinha2) 
                VALUES ('$casa', '$fora', '$data_completa', 0, 0, $torneio, '$arbitro', '$b1', '$b2')";
        
        if ($conn->query($sql)) {
            header("Location: partidas.php?agendado=1");
            exit();
        }
    }
}

$times = $conn->query("SELECT nome FROM time ORDER BY nome ASC");
$torneios = $conn->query("SELECT * FROM torneios ORDER BY nome ASC");
$proximos_jogos = $conn->query("SELECT p.*, t.nome as nome_torneio FROM partidas p LEFT JOIN torneios t ON p.torneio_id = t.id ORDER BY data_jogo ASC");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Agendar Partida</title>
    <style>
        :root { --bg: #ffffff; --primary: #000000; --border: #e5e7eb; --danger: red; }
        body { font-family: 'Segoe UI', sans-serif; display: flex; flex-direction: column; align-items: center; background: #f9f9f9; }
        
        .container { width: 90%; max-width: 900px; padding: 20px; }
        .card { background: #fff; padding: 30px; border: 1px solid var(--border); border-radius: 12px; margin-bottom: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        
        .grid-campos { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px; }
        .campo { display: flex; flex-direction: column; gap: 5px; }
        .campo label { font-size: 0.9rem; font-weight: bold; color: #444; }
        select, input { padding: 10px; border: 1px solid var(--border); border-radius: 6px; font-size: 1rem; }
        
        .btn-confirmar { background: var(--primary); color: #fff; width: 100%; padding: 15px; border: none; border-radius: 8px; margin-top: 20px; cursor: pointer; font-weight: bold; transition: 0.3s; }
        .btn-confirmar:hover { opacity: 0.8; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #fff; border-radius: 8px; overflow: hidden; }
        th, td { padding: 15px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #f4f4f4; color: #666; font-size: 0.8rem; text-transform: uppercase; }
        
        .divisor-vs { color: #999; font-weight: normal; margin: 0 5px; }
        
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 0.7rem; font-weight: bold; text-transform: uppercase; }
        .amistoso { background: #e5e7eb; color: #666; }
        .torneio { background: #000; color: #fff; }
        
        .col-acoes { display: flex; align-items: center; gap: 15px; }
        .btn-escalacao { text-decoration: none; color: var(--primary); font-weight: bold; font-size: 0.8rem; border: 1px solid var(--primary); padding: 5px 10px; border-radius: 4px; transition: 0.2s; }
        .btn-escalacao:hover { background: var(--primary); color: #fff; }
        .btn-excluir { color: var(--danger); text-decoration: none; font-weight: bold; font-size: 1.2rem; cursor: pointer; }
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

                <div class="grid-campos">
                    <div class="campo">
                        <label>Data</label>
                        <input type="date" name="data_dia" required>
                    </div>
                    <div class="campo">
                        <label>Horário</label>
                        <input type="time" name="data_hora" required>
                    </div>
                </div>

                <div class="campo">
                    <label>Tipo de Competição</label>
                    <select name="torneio_id">
                        <option value="">Amistoso (Nenhum campeonato)</option>
                        <?php while($tor = $torneios->fetch_assoc()) echo "<option value='".$tor['id']."'>🏆 ".$tor['nome']."</option>"; ?>
                    </select>
                </div>
				
				<div class="grid-campos" style="margin-top: 15px;">
				
				<div class="campo">
					<label>Árbitro Principal</label>
					<input type="text" name="arbitro" placeholder="Nome do árbitro">
				</div>
				<div class="campo">
					<label>Bandeirinha 1</label>
					<input type="text" name="bandeirinha1" placeholder="Nome do 1º assistente">
				</div>
			</div>

			<div class="campo">
				<label>Bandeirinha 2</label>
				<input type="text" name="bandeirinha2" placeholder="Nome do 2º assistente">
			</div>

                <button type="submit" name="btn_agendar" class="btn-confirmar">Confirmar Jogo</button>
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
                    <tr>
                        <td><strong><?php echo date('d/m/Y', strtotime($jogo['data_jogo'])); ?></strong></td>
                        <td><?php echo date('H:i', strtotime($jogo['data_jogo'])); ?></td>
                        <td><?php echo $jogo['time_casa']; ?> <span class="divisor-vs">X</span> <?php echo $jogo['time_fora']; ?></td>
                        <td>
                            <?php if($jogo['nome_torneio']): ?>
                                <span class="badge torneio">🏆 <?php echo $jogo['nome_torneio']; ?></span>
                            <?php else: ?>
                                <span class="badge amistoso">Amistoso</span>
                            <?php endif; ?>
                        </td>
   <td class="col-acoes">
		<a href="buscar.php?partida_id=<?php echo $jogo['id']; ?>&time_casa=<?php echo urlencode($jogo['time_casa']); ?>&time_fora=<?php echo urlencode($jogo['time_fora']); ?>" class="btn-escalacao">📋 ESCALAÇÃO</a>
		<a href="editar_partida.php?id=<?php echo $jogo['id']; ?>" style="text-decoration:none; font-size:1.2rem;" title="Editar">✏️</a>
		<a href="?excluir=<?php echo $jogo['id']; ?>" class="btn-excluir" onclick="return confirm('Excluir partida?')">❌</a>
	</td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>