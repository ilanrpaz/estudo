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
        margin: 0; padding: 0; 
        display: flex; flex-direction: column; align-items: center; 
    }

    .container { width: 90%; max-width: 900px; padding: 40px 0; }


    .agendador { 
        background: #fff; 
        padding: 40px; 
        border-radius: 12px;
        border: 1px solid var(--border);
        box-shadow: var(--shadow);
        margin-bottom: 50px;
    }

    h1, h2 { 
        font-size: 1.5rem; 
        font-weight: 800; 
        text-transform: uppercase; 
        margin-bottom: 25px;
        letter-spacing: -0.5px;
    }

    .campo { margin-bottom: 20px; }

    label { 
        display: block; 
        margin-bottom: 8px; 
        font-weight: 600; 
        font-size: 0.85rem;
        color: #4b5563;
        text-transform: uppercase;
    }

    select, input[type="datetime-local"] { 
        width: 100%; padding: 12px 15px; 
        border: 1px solid var(--border); 
        border-radius: 8px;
        font-size: 1rem;
        background-color: #f9fafb;
        font-family: inherit;
    }

    button { 
        background: var(--primary); 
        color: #fff; border: none; 
        padding: 16px; width: 100%;
        border-radius: 8px;
        font-weight: 700;
        text-transform: uppercase;
        cursor: pointer; 
        transition: 0.2s;
        margin-top: 10px;
        letter-spacing: 1px;
    }

    button:hover { opacity: 0.8; transform: translateY(-1px); }


    table { 
        width: 100%; 
        border-collapse: collapse; 
        background: #fff;
    }

    th { 
        text-align: left; 
        padding: 15px 20px;
        background: #f3f4f6;
        border-bottom: 2px solid var(--primary);
        font-size: 0.75rem;
        text-transform: uppercase;
        color: #374151;
    }

    td { 
        padding: 18px 20px; 
        border-bottom: 1px solid var(--border); 
        font-size: 1rem;
    }

    tr:hover { background-color: #f9fafb; }

    
    .data-txt {
        font-weight: 700;
        color: #111;
        font-family: monospace;
        font-size: 1.1rem;
    }

    .confronto-txt {
        font-weight: 600;
        color: #374151;
    }

    .confronto-txt span { color: #999; margin: 0 10px; }
</style>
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
                        $times->data_seek(0); 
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
                        $times->data_seek(0);
                        while($t = $times->fetch_assoc()): 
                        ?>
                            <option value="<?php echo $t['nome']; ?>"><?php echo $t['nome']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="campo">
                    <label>Data e Horário do Confronto</label>
                    <input type="datetime-local" name="data_jogo" step="1" required>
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
            <td class="data-txt">
                <?php echo date('d/m/Y H:i', strtotime($jogo['data_jogo'])); ?>
            </td>

            <td class="confronto-txt">
                <?php echo $jogo['time_casa']; ?> <span>X</span> <?php echo $jogo['time_fora']; ?>
            </td>
        </tr>
    <?php endwhile; ?>
</tbody>
</table>
        </section>

    </div>

</body>
</html>