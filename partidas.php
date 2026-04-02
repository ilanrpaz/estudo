<?php
include "conexao.php";

if (isset($_POST["btn_agendar"])) {
    $casa = $_POST["time_casa"];
    $fora = $_POST["time_fora"];
    $data_agendada = $_POST["data_jogo"];

    if ($casa != $fora) {
        $sql = "INSERT INTO partidas (time_casa, time_fora, data_jogo, gols_casa, gols_fora) 
                VALUES ('$casa', '$fora', '$data_agendada', 0, 0)";
        
        if ($conn->query($sql)) {
            header("Location: partidas.php?agendado=1");
            exit();
        }
    } else {
        echo "<script>alert('Um time não pode jogar contra si mesmo!');</script>";
    }
}
$times = $conn->query("SELECT nome FROM time ORDER BY nome ASC");
$proximos_jogos = $conn->query("SELECT * FROM partidas ORDER BY data_jogo ASC");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Agendar Partidas | Elite League</title>
</head>
<body>

    <?php include 'menu.php'; ?>

    <div class="container">
        
        <section class="agendador">
            <h1>📅 Agendar Novo Jogo</h1>
            
            <?php if(isset($_GET['agendado'])): ?>
                <p style="color: green; font-weight: bold;">✓ Jogo agendado com sucesso!</p>
            <?php endif; ?>

            <form action="partidas.php" method="POST">
                
                <div class="campo">
                    <label>Time da Casa (Mandante)</label>
                    <select name="time_casa" required>
                        <option value="">Selecione o time...</option>
                        <?php 
                        $times->data_seek(0); // Volta pro início da lista
                        while($t = $times->fetch_assoc()): 
                        ?>
                            <option value="<?php echo $t['nome']; ?>"><?php echo $t['nome']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="campo">
                    <label>Time Visitante</label>
                    <select name="time_fora" required>
                        <option value="">Selecione o time...</option>
                        <?php 
                        $times->data_seek(0); // Volta pro início de novo para o segundo select
                        while($t = $times->fetch_assoc()): 
                        ?>
                            <option value="<?php echo $t['nome']; ?>"><?php echo $t['nome']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="campo">
                    <label>Data e Horário do Confronto</label>
                    <input type="datetime-local" name="data_jogo" required>
                </div>

                <button type="submit" name="btn_agendar">Confirmar Agendamento</button>
            </form>
        </section>

        <hr>

        <section class="lista-jogos">
            <h2>🗓️ Calendário de Jogos</h2>
            <table class="tabela-jogos">
    <thead>
        <tr>
            <th>Data / Hora</th>
            <th>Confronto</th>
        </tr>
    </thead>
    <tbody>
        <?php while($jogo = $proximos_jogos->fetch_assoc()): ?>
            <tr>
                <td class="data-txt"><?php echo date('d/m/Y H:i', strtotime($jogo['data_jogo'])); ?></td>
                <td class="confronto-txt">
                    <?php echo $jogo['time_casa']; ?> <span>VS</span> <?php echo $jogo['time_fora']; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>
        </section>

    </div>

</body>
</html>