<?php
include "conexao.php";

if (isset($_GET['excluir'])) {
    $id_excluir = intval($_GET['excluir']); 
    $sql_delete = "DELETE FROM torneios WHERE id = $id_excluir";
    
    if ($conn->query($sql_delete)) {
        header("Location: torneio.php?deletado=1");
        exit();
    }
}
if (isset($_POST["btn_torneio"])) {
    $nome = $_POST["nome_torneio"];
    $formato = $_POST["formato"];
    $sql = "INSERT INTO torneios (nome, formato) VALUES ('$nome', '$formato')";
    if ($conn->query($sql)) {
        header("Location: torneio.php?sucesso=1");
        exit();
    }
}

$lista_torneios = $conn->query("SELECT * FROM torneios ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Meus Torneios</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; display: flex; flex-direction: column; align-items: center; background: #f4f7f6; }
        .container { width: 90%; max-width: 600px; padding: 40px 0; }
        .card { background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 20px; }
        input, select { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-size: 1rem; }
        button { width: 100%; padding: 15px; background: #000; color: #fff; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; margin-top: 10px; }
        
        .item-torneio { background: white; padding: 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; }
        .acoes { display: flex; align-items: center; gap: 10px; }
        
        .btn-ver { text-decoration: none; color: #000; font-weight: bold; border: 1px solid #000; padding: 5px 15px; border-radius: 5px; font-size: 0.8rem; }
        .btn-excluir { text-decoration: none; color: #ff4d4d; font-size: 1.2rem; transition: 0.2s; }
        .btn-excluir:hover { transform: scale(1.2); }
        
        .badge-formato { font-size: 0.7rem; color: #666; background: #eee; padding: 2px 6px; border-radius: 4px; display: block; margin-top: 5px; }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="container">
        <div class="card">
            <h1>🏆 Novo Torneio</h1>
            <form method="POST">
                <label>Nome da Competição</label>
                <input type="text" name="nome_torneio" placeholder="Ex: Champions League" required>
                
                <label>Formato do Torneio</label>
                <select name="formato" required>
                    <option value="pontos_corridos">Pontos Corridos</option>
                    <option value="mata_mata">Mata-Mata (Eliminatórias)</option>
                </select>
                
                <button type="submit" name="btn_torneio">Criar Torneio</button>
            </form>
        </div>

        <h2>Torneios Ativos</h2>
        <?php while($t = $lista_torneios->fetch_assoc()): ?>
            <div class="item-torneio">
                <div>
                    <strong><?php echo $t['nome']; ?></strong>
                    <span class="badge-formato">
                        <?php echo ($t['formato'] == 'mata_mata') ? '⚔️ Mata-Mata' : '📈 Pontos Corridos'; ?>
                    </span>
                </div>
                <div class="acoes">
                    <a href="torneio2.php?id=<?php echo $t['id']; ?>" class="btn-ver">GERENCIAR JOGOS</a>
                    <a href="?excluir=<?php echo $t['id']; ?>" 
                       class="btn-excluir" 
                       onclick="return confirm('Tem certeza que deseja excluir o torneio: <?php echo $t['nome']; ?>?')">❌️</a>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>