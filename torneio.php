<?php
include "conexao.php";

if (isset($_POST["btn_torneio"])) {
    $nome = $_POST["nome_torneio"];
    $sql = "INSERT INTO torneios (nome) VALUES ('$nome')";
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
    <title>Mata-a-Mata</title>
    <style>
        :root { --bg: #ffffff; --primary: #000000; --border: #e5e7eb; }
        body { font-family: 'Segoe UI', sans-serif; display: flex; flex-direction: column; align-items: center; }
        .container { width: 90%; max-width: 600px; padding: 40px 0; }
        .card { background: #fff; padding: 30px; border: 1px solid var(--border); border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid var(--border); border-radius: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 15px; background: #000; color: #fff; border: none; border-radius: 8px; font-weight: 800; cursor: pointer; text-transform: uppercase; }
        .item-torneio { padding: 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; }
        .btn-ver { text-decoration: none; color: #000; font-weight: bold; border: 1px solid #000; padding: 5px 15px; border-radius: 5px; font-size: 0.8rem; }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="container">
        <div class="card">
            <h1>🏆 Novo Torneio</h1>
            <form method="POST">
                <input type="text" name="nome_torneio" placeholder="Nome da competição" required>
                <button type="submit" name="btn_torneio">Criar Torneio</button>
            </form>
        </div>

        <h2 style="margin-top:40px; text-transform: uppercase; font-size: 1rem;">Meus Torneios</h2>
        <?php while($t = $lista_torneios->fetch_assoc()): ?>
            <div class="item-torneio">
                <span><?php echo $t['nome']; ?></span>
                <a href="ver_torneio.php?id=<?php echo $t['id']; ?>" class="btn-ver">GERENCIAR JOGOS</a>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>