<?php
include "conexao.php";

$partida_id = isset($_GET['partida_id']) ? intval($_GET['partida_id']) : 0;
$time_casa = $_GET['time_casa'] ?? '';
$time_fora = $_GET['time_fora'] ?? '';

if (isset($_GET['add_id'])) {
    $id_jog = intval($_GET['add_id']);
    $conn->query("INSERT INTO escalacao (partida_id, jogador_id) VALUES ($partida_id, $id_jog)");
    header("Location: buscar.php?partida_id=$partida_id&time_casa=$time_casa&time_fora=$time_fora");
    exit();
}

if (isset($_GET['rem_id'])) {
    $id_esc = intval($_GET['rem_id']);
    $conn->query("DELETE FROM escalacao WHERE id = $id_esc");
    header("Location: buscar.php?partida_id=$partida_id&time_casa=$time_casa&time_fora=$time_fora");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Escalação Oficial</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; padding: 20px; }
        .container { max-width: 1100px; margin: auto; background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .header-jogo { text-align: center; font-size: 24px; font-weight: bold; margin-bottom: 30px; color: #333; }
        .grid-escalacao { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        .bloco-time { border: 1px solid #e0e0e0; border-radius: 8px; padding: 15px; background: #fcfcfc; }
        h3 { text-align: center; margin-top: 0; color: #555; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { text-align: left; font-size: 12px; color: #888; text-transform: uppercase; padding: 5px; }
        td { padding: 10px 5px; border-bottom: 1px solid #f0f0f0; }
        
        .titulares-lista { background: #fff; border: 1px solid #d4edda; border-radius: 5px; min-height: 50px; margin-bottom: 15px; }
        .btn-add { color: #28a745; text-decoration: none; font-size: 13px; font-weight: bold; border: 1px solid #28a745; padding: 3px 8px; border-radius: 4px; }
        .btn-rem { color: #dc3545; text-decoration: none; font-size: 11px; }
        .vazio { color: #aaa; font-style: italic; font-size: 13px; text-align: center; padding: 10px; }
        .btn-voltar { display: block; width: 200px; margin: 30px auto; text-align: center; background: #333; color: #fff; padding: 12px; border-radius: 8px; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <div class="header-jogo">
        <?php echo $time_casa; ?> <span style="color:#bbb">VS</span> <?php echo $time_fora; ?>
    </div>

    <div class="grid-escalacao">
        
        <div class="bloco-time">
            <h3><?php echo $time_casa; ?></h3>
            
            <p><strong>Time Titular:</strong></p>
            <div class="titulares-lista">
                <table>
                    <?php
                    $t_casa = $conn->query("SELECT e.id, j.nome FROM escalacao e JOIN jogadores j ON e.jogador_id = j.id WHERE e.partida_id = $partida_id AND j.time = '$time_casa'");
                    if($t_casa->num_rows == 0) echo "<div class='vazio'>Nenhum titular selecionado</div>";
                    while($row = $t_casa->fetch_assoc()): ?>
                        <tr>
                            <td> <?php echo $row['nome']; ?></td>
                            <td width="30"><a href="?partida_id=<?php echo $partida_id; ?>&time_casa=<?php echo $time_casa; ?>&time_fora=<?php echo $time_fora; ?>&rem_id=<?php echo $row['id']; ?>" class="btn-rem">Remover</a></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            </div>

            <p><small>Jogador Disponível:</small></p>
            <table>
                <?php
                $j_casa = $conn->query("SELECT * FROM jogadores WHERE time = '$time_casa' AND id NOT IN (SELECT jogador_id FROM escalacao WHERE partida_id = $partida_id) ORDER BY nome");
                while($jog = $j_casa->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $jog['nome']; ?></td>
                        <td width="80"><a href="?partida_id=<?php echo $partida_id; ?>&time_casa=<?php echo $time_casa; ?>&time_fora=<?php echo $time_fora; ?>&add_id=<?php echo $jog['id']; ?>" class="btn-add">ESCALAR</a></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <div class="bloco-time">
            <h3><?php echo $time_fora; ?></h3>

            <p><strong>Time TITULAR:</strong></p>
            <div class="titulares-lista">
                <table>
                    <?php
                    $t_fora = $conn->query("SELECT e.id, j.nome FROM escalacao e JOIN jogadores j ON e.jogador_id = j.id WHERE e.partida_id = $partida_id AND j.time = '$time_fora'");
                    if($t_fora->num_rows == 0) echo "<div class='vazio'>Nenhum titular selecionado</div>";
                    while($row = $t_fora->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['nome']; ?></td>
                            <td width="30"><a href="?partida_id=<?php echo $partida_id; ?>&time_casa=<?php echo $time_casa; ?>&time_fora=<?php echo $time_fora; ?>&rem_id=<?php echo $row['id']; ?>" class="btn-rem">Remover</a></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            </div>

            <p><small>Jogador Disponível:</small></p>
            <table>
                <?php
                $j_fora = $conn->query("SELECT * FROM jogadores WHERE time = '$time_fora' AND id NOT IN (SELECT jogador_id FROM escalacao WHERE partida_id = $partida_id) ORDER BY nome");
                while($jog = $j_fora->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $jog['nome']; ?></td>
                        <td width="80"><a href="?partida_id=<?php echo $partida_id; ?>&time_casa=<?php echo $time_casa; ?>&time_fora=<?php echo $time_fora; ?>&add_id=<?php echo $jog['id']; ?>" class="btn-add">ESCALAR</a></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>

    </div>

    <a href="partidas.php" class="btn-voltar">Salvar Escalação</a>
</div>

</body>
</html>