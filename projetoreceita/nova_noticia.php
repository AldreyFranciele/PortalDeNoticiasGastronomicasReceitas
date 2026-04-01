<?php
require 'conexao.php';
require 'funcoes.php';
verificaLogin();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $conteudo = $_POST['conteudo'];
    $imagem = $_POST['imagem'];
    $autor = $_SESSION['user_id'];
    
    $stmt = $pdo->prepare("INSERT INTO noticias (titulo, noticia, imagem, autor_id) VALUES (?, ?, ?, ?)");
    $stmt->execute([$titulo, $conteudo, $imagem, $autor]);
    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow p-4 mx-auto" style="max-width: 800px;">
            <h2 class="mb-4">Publicar Nova Receita</h2>
            <form method="POST">
                <div class="mb-3">
                    <label>Título</label>
                    <input type="text" name="titulo" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>URL da Imagem</label>
                    <input type="url" name="imagem" class="form-control" placeholder="https://exemplo.com/foto.jpg">
                </div>
                <div class="mb-3">
                    <label>Receita / Conteúdo</label>
                    <textarea name="conteudo" class="form-control" rows="10" required></textarea>
                </div>
                <button type="submit" class="btn btn-custom">Publicar</button>
                <a href="dashboard.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</body>
</html>