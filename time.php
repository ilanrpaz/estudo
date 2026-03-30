<?
include "banc_time.php";

if (isset($_POST["botao"])) {
    $nome = $_POST["nome_time"];
	$foto = $_FILES['logo_time']['name']; 
    $caminho = "uploads/" . $foto;
	
	move_uploaded_file($_FILES['logo_time']['tmp_name'], $caminho);

    if (isset($_POST["id_time"])) {
        $id = $_POST["id_time"];
        $sql = "UPDATE time SET nome = '$nome', logo_url = '$foto' WHERE id = $id";
    } 
    else {
        $sql = "INSERT INTO time (nome, logo_url) VALUES ('$nome', '$foto')";
    }
    if ($conn->query($sql)) {
        header("Location: time.php");
        exit();
    }
}

if (isset($_GET['excluir'])) {
    $id_excluir = $_GET['excluir'];
    $conn->query("DELETE FROM time WHERE id = $id_excluir");
    header("Location: time.php");
    exit();
}
$times_editar = null;
if (isset($_GET['editar'])) {
    $id_edit = $_GET['editar'];
    $resul_edit = $conn->query("SELECT * FROM time WHERE id = $id_edit");
    $times_editar = $resul_edit->fetch_assoc();
}
$resultado = $conn->query("SELECT * FROM time ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciamento de Times</title>
    <style>
        table { width: 50%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
		tr:hover { background-color: #f9f9f9; }
			button { background-color: #28a745; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; }
			button:hover { background-color: #218838; }
		form { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); display: inline-block; }
        input[type="text"] { padding: 8px; border: 1px solid #ccc; border-radius: 4px; width: 250px; }
        
    </style>
</head>
<body>
<?php if ($times_editar): ?>
       
        <form method="POST" action="time.php" enctype="multipart/form-data">
            <h1>Editando Time: <?php echo $times_editar['nome']; ?></h1>
            <input type="hidden" name="id_time" value="<?php echo $times_editar['id']; ?>">
            
            <label>Novo Nome:</label>
            <input type="text" name="nome_time" value="<?php echo $times_editar['nome']; ?>" required>
            <br><br>
            <button type="submit" name="botao">Atualizar Dados</button>
            <a href="time.php">Cancelar</a>
        </form>

    <?php else: ?>
  
        <h1>Novo Time</h1>
        <form method="POST" action="time.php" enctype="multipart/form-data">
            <label>Nome do Time:</label>
            <input type="text" name="nome_time" required>
            <br><br>
            <label>Logo:</label>
            <input type="file" name="logo_time">
            <br><br>
            <button type="submit" name="botao">Salvar Time</button>
        </form>
    <?php endif; ?>

    <hr>

    <table>
        <thead>
            <tr>
                <th>Time</th>
				 <th>Escudo</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <tbody>
            <?php while($linha = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $linha['nome']; ?></td>
                    <td>
					<img src="uploads/<?php echo $linha['logo_url']; ?>" width="50"></td>
<td>
						<a href="?editar=<?php echo $linha['id']; ?>" style="text-decoration:none;">✏️</a>
                        <a href="?excluir=<?php echo $linha['id']; ?>" style="text-decoration:none;" onclick="return confirm('Deseja apagar?')">❌</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
				
           
        </tbody>
    </table>
</body>