<?php
include 'conexao.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome_jogador'];
    $time = $_POST['time_jogador'];
    
    if (isset($_POST['id_jogador'])) {
        $id = $_POST['id_jogador'];
        $sql = "UPDATE jogadores SET nome='$nome', time='$time' WHERE id=$id";
        $destino = "teste.php?msg=alterado"; 
    } else {
        $sql = "INSERT INTO jogadores (nome, time) VALUES ('$nome', '$time')";
        $destino = "teste.php?msg=cadastrado"; 
    }
    
    $conn->query($sql);
    header("Location: $destino");
    exit();
}

if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];
    $conn->query("DELETE FROM jogadores WHERE id = $id");
    header("Location: teste.php?msg=excluido"); 
    exit();
}

$jogador_para_editar = null;
if (isset($_GET['editar'])) {
    $id_edit = $_GET['editar'];
    $resul_edit = $conn->query("SELECT * FROM jogadores WHERE id = $id_edit");
    $jogador_para_editar = $resul_edit->fetch_assoc();
}

$resultado = $conn->query("SELECT * FROM jogadores ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro do Jogador</title>
    <style>
        /* O SEU CSS EXATAMENTE COMO VOCÊ MANDOU */
        body { 
            display: flex; flex-direction: column; align-items: center; justify-content: center; 
            min-height: 100vh; margin: 0; gap: 20px;
            background-image: url('https://images.unsplash.com/photo-1521733089267-6a700bb73e29?q=80&w=1974&auto=format&fit=crop');
            background-size: cover; background-attachment: fixed; font-family: sans-serif;
        }
        form, table { 
            background-color: rgba(255, 255, 255, 0.95); padding: 30px; 
            border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.3); width: 350px; 
        }
        form { display: flex; flex-direction: column; }
        table { border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .icon-bola { display: block; margin: 0 auto 10px; width: 60px; }
        .teste { padding: 10px; margin-bottom: 15px; border-radius: 5px; border: 1px solid #ddd; }
        #botao_salvar { background-color: #696969; color: white; border: none; padding: 12px; border-radius: 8px; cursor: pointer; font-weight: bold; }
        #botao_salvar:hover { background-color: #000; }
    </style>
</head>
<body>
     <?php if (isset($_GET['msg'])): ?>
    <div style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 10px; margin-bottom: 20px; width: 350px; text-align: center; border: 1px solid #c3e6cb; font-weight: bold;">
        <?php 
            if ($_GET['msg'] == 'excluido') echo "Registro removido com sucesso!";
            if ($_GET['msg'] == 'cadastrado') echo "Jogador cadastrado!";
            if ($_GET['msg'] == 'alterado') echo "Alterações salvas!";
        ?>
    </div>
	
<?php endif; ?>
    <?php if ($jogador_para_editar): ?>
       
        <form method="POST">
            <img src="https://cdn-icons-png.flaticon.com/512/33/33736.png" class="icon-bola">
            <h2>Editando Jogador</h2>
            <input type="hidden" name="id_jogador" value="<?php echo $jogador_para_editar['id']; ?>">
            
            <label>Nome:</label>
            <input type="text" class="teste" name="nome_jogador" value="<?php echo $jogador_para_editar['nome']; ?>" required>
            
            <label>Time:</label>
            <select class="teste" name="time_jogador" required>
                <option value="Corinthians" <?php if($jogador_para_editar['time'] == 'Corinthians') echo 'selected'; ?>>Corinthians</option>
                <option value="São Paulo" <?php if($jogador_para_editar['time'] == 'São Paulo') echo 'selected'; ?>>São Paulo</option>
                <option value="Palmeiras" <?php if($jogador_para_editar['time'] == 'Palmeiras') echo 'selected'; ?>>Palmeiras</option>
                <option value="Santos" <?php if($jogador_para_editar['time'] == 'Santos') echo 'selected'; ?>>Santos</option>
            </select>
            <button type="submit" id="botao_salvar" style="background: #007bff;">Salvar Alterações</button>
            <a href="teste.php" style="text-align:center; margin-top:10px; text-decoration:none; color:gray;">Cancelar</a>
        </form>

    <?php else: ?>
        
		
	
        <form method="POST">
            <img src="https://cdn-icons-png.flaticon.com/512/33/33736.png" class="icon-bola">
            <h2>Ficha do Jogador</h2>
            
            <label>Nome do Jogador:</label>
            <input type="text" class="teste" name="nome_jogador" placeholder="Digite seu nome..." required>
            
            <label>Seu Time:</label>
            <select class="teste" name="time_jogador" required>
                <option value="" disabled selected>Escolha o Time...</option>
                <option value="Corinthians">Corinthians</option>
                <option value="São Paulo">São Paulo</option>
                <option value="Palmeiras">Palmeiras</option>
                <option value="Santos">Santos</option>
            </select>
            <button type="submit" id="botao_salvar">Salvar</button>
        </form>

        
        <table>
            <tr>
                <th>Jogador</th>
                <th>Time</th>
                <th>Ação</th>
            </tr>
            <?php while($linha = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $linha['nome']; ?></td>
                    <td><strong><?php echo $linha['time']; ?></strong></td>
                    <td>
                        <a href="?editar=<?php echo $linha['id']; ?>" style="text-decoration:none;">✏️</a>
                        <a href="?excluir=<?php echo $linha['id']; ?>" style="text-decoration:none;" onclick="return confirm('Deseja apagar?')">❌</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php endif; ?>

</body>
</html>