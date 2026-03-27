<?

$nome_time = "";

if (isset($_POST["bt_salvar"])){
	$nome_time = $_POST["nome_time"]; 
	$formato = $_POST["escudo"];
 if ($formato == "es_redondo") {
        $estilo_escudo = "border-radius: 50%;";
    } else {
        $estilo_escudo = "border-radius: 0%;";
} }
echo "<h3>Time: $nome_time</h3>";
echo "<div style='width: 100px; height: 100px; border: 3px solid #000; background-color: #ccc; display: flex; align-items: center; justify-content: center; $estilo_escudo'>
            LOGO
          </div>";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Times</title>
</head>
<body>
    <h1>Gerenciamento de novos Times</h1>
	<h1>Cadastrar Novo Time</h1>

<form method="POST" action="time.php" enctype="multipart/form-data">
        <label>Nome do Time:</label>
			<input type="text" name="nome_time" required placeholder="Ex: Corinthians">
			<input type="file" name="logo_time">
			<br> </br>
		<label>Formato do time:</label>
	<select name="escudo">
		<option value="es_quadrado">Quadrado</option>
		<option value="es_redondo">Redondo</option>
	</select>
	<br> </br>
			<button type="submit" name="bt_salvar">Salvar Time</button>
</form>

</body>
</html>