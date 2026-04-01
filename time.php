<?
include "conexao.php";

if (isset($_POST["botao"])) {
    $nome = $_POST["nome_time"];
	
	if (!empty($_FILES['logo_time']['name'])) {
        $foto = $_FILES['logo_time']['name']; 
        $caminho = "uploads/" . $foto;
        move_uploaded_file($_FILES['logo_time']['tmp_name'], $caminho);
    } else {
        $foto = isset($_POST['foto_atual']) ? $_POST['foto_atual'] : "";
    }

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
        :root {
            --primary: #2563eb;
            --bg: #f8fafc;
            --text: #1e293b;
            --white: #ffffff;
            --border: #e2e8f0;
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--bg); 
            color: var(--text); 
            margin: 0; 
            padding: 40px; 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
        }

        .container { width: 100%; max-width: 900px; }

        
        .card { 
            background: var(--white); 
            padding: 30px; 
            border-radius: 12px; 
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); 
            margin-bottom: 30px;
            border: 1px solid var(--border);
        }

        h1 { font-size: 1.5rem; margin-bottom: 20px; color: var(--primary); }

        .form-group { margin-bottom: 15px; }
        
        label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 0.9rem; }

        input[type="text"] { 
            width: 100%; padding: 12px; border: 1px solid var(--border); 
            border-radius: 6px; box-sizing: border-box; font-size: 1rem;
        }

        input[type="file"] { padding: 10px 0; }

        button { 
            background-color: var(--primary); color: white; border: none; 
            padding: 12px 24px; border-radius: 6px; cursor: pointer; 
            font-weight: 600; transition: 0.3s; width: 100%;
        }

        button:hover { background-color: #1d4ed8; transform: translateY(-1px); }

        .cancel-link { 
            display: block; text-align: center; margin-top: 15px; 
            text-decoration: none; color: #64748b; font-size: 0.9rem; 
        }

        table { 
            width: 100%; border-collapse: collapse; background: var(--white); 
            border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }

        th { background-color: #f1f5f9; padding: 15px; text-align: left; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em; }
        
        td { padding: 15px; border-top: 1px solid var(--border); vertical-align: middle; }

        tr:hover { background-color: #f8fafc; }

        .team-logo { width: 45px; height: 45px; object-fit: cover; border-radius: 8px; background: #eee; border: 1px solid var(--border); }

        .btn-action { text-decoration: none; margin-right: 10px; font-size: 1.2rem; transition: 0.2s; }
        .btn-action:hover { opacity: 0.7; }

    </style>
</head>
<body>
<?php include 'menu.php'; ?>

<?php if ($times_editar): ?>
       
        <form method="POST" action="time.php" enctype="multipart/form-data">
            <h1>Editando Time: <?php echo $times_editar['nome']; ?></h1>
            <input type="hidden" name="id_time" value="<?php echo $times_editar['id']; ?>">
            
            <label>Novo Nome:</label>
            <input type="text" name="nome_time" value="<?php echo $times_editar['nome']; ?>" required>
            <br><br>
			<label>Nova Logo (opcional):</label>
			<input type="hidden" name="foto_atual" value="<?php echo $times_editar['logo_url']; ?>">
			<input type="file" name="logo_time">
			<br> </br>
            <button type="submit" name="botao">Atualizar Dados</button>
            <a href="time.php">Cancelar</a>
        </form>

    <?php else: ?>
  
        <h1>🏆 Cadastrar Novo Time</h1>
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