<?
include "banc_time.php";


$nome_time = "";
$estilo_escudo = ""; 

if (isset($_POST["bt_salvar"])) {
    $nome_time = $_POST["nome_time"];
	
	
echo "<h3>Time: $nome_time</h3>";
echo "<pre>";
print_r($_FILES['logo_time']);
echo "</pre>";
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Times</title>
</head>
<body>
    <h1>Gerenciamento de Novos Times</h1>
    
    <form method="POST" action="time.php" enctype="multipart/form-data">
        <label>Nome do Time:</label>
        <input type="text" name="nome_time" required placeholder="Ex: Corinthians">
        
        <br><br>
        
        <label>Logo do Time:</label>
        <input type="file" name="logo_time">
        
        <br><br>
       
        <button type="submit" name="bt_salvar">Salvar Time</button>
    </form>
</body>
</html>