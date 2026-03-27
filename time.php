<?
include "banc_time.php";

if (isset($_POST["bt_salvar"])) {
    $nome_time = $_POST["nome_time"];
    
    
    $sql = "INSERT INTO time (nome) VALUES ('$nome_time')";
    
    if ($conn->query($sql)) {
        header("Location: time.php");
        exit();
    } else {
        echo "Erro ao salvar: " . $conn->error;
    }
}

if (isset($_GET['excluir'])) {
    $id_excluir = $_GET['excluir'];
    $conn->query("DELETE FROM time WHERE id = $id_excluir");
    header("Location: time.php");
    exit();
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
    </style>
</head>
<body>
    <h1>Novo Time</h1>
    
    <form method="POST" action="time.php" enctype="multipart/form-data">
        <label>Nome do Time:</label>
        <input type="text" name="nome_time" required>
        <br><br>
        <label>Logo:</label>
        <input type="file" name="logo_time">
        <br><br>
        <button type="submit" name="bt_salvar">Salvar Time</button>
    </form>

    <hr>

    <table>
        <thead>
            <tr>
                <th>Time</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <tbody>
            <?php while($linha = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $linha['nome']; ?></td>
                    <td>
                         <a href="?excluir=<?php echo $linha['id']; ?>" style="text-decoration:none;" onclick="return confirm('Deseja apagar?')">❌</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
				
           
        </tbody>
    </table>
</body>