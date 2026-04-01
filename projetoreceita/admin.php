<?php
require 'conexao.php';
require 'funcoes.php';
verificaAdmin();

$sql = "SELECT n.*, u.nome as autor_nome FROM noticias n 
        JOIN usuarios u ON n.autor_id = u.id 
        ORDER BY n.data_publicacao DESC";
$noticias = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-danger">
        <div class="container">
            <span class="navbar-brand">🛡️ Painel Administrativo</span>
            <a href="index.php" class="btn btn-light btn-sm">Ver Site</a>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="alert alert-info">Você está logado como <strong>Administrador</strong>. Pode gerenciar todo o conteúdo.</div>
        
        <div class="card shadow">
            <div class="card-body">
                <h4 class="mb-3">Todas as Notícias do Portal</h4>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Título</th>
                            <th>Autor</th>
                            <th>Data</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($noticias as $n): ?>
                        <tr>
                            <td><?= $n['id'] ?></td>
                            <td><?= htmlspecialchars($n['titulo']) ?></td>
                            <td><?= htmlspecialchars($n['autor_nome']) ?></td>
                            <td><?= formatarData($n['data_publicacao']) ?></td>
                            <td>
                                <a href="editar_noticia.php?id=<?= $n['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                                <a href="excluir_noticia.php?id=<?= $n['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza?')">Excluir</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>