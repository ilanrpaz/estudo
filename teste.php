<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'conexao.php'; 


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome_jogador'];
    $time = $_POST['time_jogador'];
    
    if (isset($_POST['id_jogador']) && !empty($_POST['id_jogador'])) {
        $id = $_POST['id_jogador'];
        $sql = "UPDATE jogadores SET nome='$nome', time='$time' WHERE id=$id";
    } else {
        $sql = "INSERT INTO jogadores (nome, time) VALUES ('$nome', '$time')";
    }
    
    if($conn->query($sql)) {
        header("Location: teste.php");
        exit();
    }
}


if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];
    $conn->query("DELETE FROM jogadores WHERE id = $id");
    header("Location: teste.php"); 
    exit();
}


$jogador_para_editar = null;
if (isset($_GET['editar'])) {
    $id_edit = $_GET['editar'];
    $resul_edit = $conn->query("SELECT * FROM jogadores WHERE id = $id_edit");
    $jogador_para_editar = $resul_edit->fetch_assoc();
}


$lista_times = $conn->query("SELECT nome FROM time ORDER BY nome ASC");
$resultado_jogadores = $conn->query("SELECT * FROM jogadores ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro do Jogador</title>
    <style>
        body { display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 100vh; margin: 0; gap: 20px; background-image: url('https://images.unsplash.com/photo-1521733089267-6a700bb73e29?q=80&w=1974&auto=format&fit=crop'); background-size: cover; background-attachment: fixed; font-family: sans-serif; }
        form, table { background-color: rgba(255, 255, 255, 0.95); padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.3); width: 400px; }
        form { display: flex; flex-direction: column; }
        table { border-collapse: collapse; margin-top: 20px; width: 500px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .input_estilo { padding: 10px; margin-bottom: 15px; border-radius: 5px; border: 1px solid #ddd; width: 100%; box-sizing: border-box; }
        #btn_salvar { background-color: #333; color: white; border: none; padding: 12px; border-radius: 8px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <?php if(file_exists('menu.php')) include 'menu.php'; ?>

    <form method="POST">
        <h2><?php echo $jogador_para_editar ? "Editar Jogador" : "Ficha do Jogador"; ?></h2>
        
        <?php if ($jogador_para_editar): ?>
            <input type="hidden" name="id_jogador" value="<?php echo $jogador_para_editar['id']; ?>">
        <?php endif; ?>

        <label>Nome do Jogador:</label>
        <input type="text" class="input_estilo" name="nome_jogador" value="<?php echo $jogador_para_editar ? $jogador_para_editar['nome'] : ''; ?>" required>

        <label>Seu Time:</label>
        <select class="input_estilo" name="time_jogador" required>
            <option value="" disabled <?php echo !$jogador_para_editar ? 'selected' : ''; ?>>Escolha o Time...</option>
            <?php 
            
            if ($lista_times && $lista_times->num_rows > 0) {
                while($t = $lista_times->fetch_assoc()) {
                    $selected = ($jogador_para_editar && $jogador_para_editar['time'] == $t['nome']) ? 'selected' : '';
                    echo "<option value='".$t['nome']."' $selected>".$t['nome']."</option>";
                }
            } else {
                echo "<option value=''>ERRO: Nenhum time no banco!</option>";
            }
            ?>
        </select>

        <button type="submit" id="btn_salvar">Salvar Dados</button>
        <?php if ($jogador_para_editar): ?>
            <a href="teste.php" style="margin-top:10px; text-align:center;">Cancelar</a>
        <?php endif; ?>
    </form>

    <table>
        <tr><th>Jogador</th><th>Time</th><th>Ações</th></tr>
        <?php if ($resultado_jogadores): ?>
            <?php while($row = $resultado_jogadores->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['nome']; ?></td>
                    <td><strong><?php echo $row['time']; ?></strong></td>
                    <td>
                        <a href="?editar=<?php echo $row['id']; ?>">✏️</a>
                        <a href="?excluir=<?php echo $row['id']; ?>" onclick="return confirm('Apagar?')">❌</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php endif; ?>
    </table>
</body>
</html>