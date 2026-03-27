<?

$nome_time = "";

if (isset($_POST["bt_salvar"])){
	$nome_time = $_POST["nome_time"]; 

$logo = $_FILES['logo_time'];
echo $nome_time; }
echo $logo;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Times</title>
</head>
<body>
    <h1>Gerenciar Times</h1>
	<h1>Cadastrar Novo Time</h1>

    <form method="POST" action="time.php" enctype="multipart/form-data">
        <label>Nome do Time:</label>
        <input type="text" name="nome_time" required placeholder="Ex: Corinthians">
		<input type="file" name="logo_time">
        <button type="submit" name="bt_salvar">Salvar Time</button>
    </form>


    <hr>
</body>
</html>