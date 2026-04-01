<?php
require 'conexao.php';
require 'funcoes.php';
verificaLogin();

$stmt = $pdo->prepare("SELECT * FROM noticias WHERE autor_id = ? ORDER BY data_publicacao DESC");
$stmt->execute([$_SESSION['user_id']]);
$minhas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
   <!-- INÍCIO DO MENU NAVBAR - COPIAR PARA TODAS AS PÁGINAS -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-utensils"></i> Gastronomia
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Início</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="quem-somos.php">Quem Somos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contato.php">Contato</a>
                </li>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <!-- USUÁRIO LOGADO -->
                    <li class="nav-item">
                        <a class="nav-link" href="perfil.php">Meu Perfil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Painel</a>
                    </li>
                    <?php if(isset($_SESSION['user_nivel']) && $_SESSION['user_nivel'] == 2): ?>
                        <li class="nav-item">
                            <a class="nav-link text-danger fw-bold" href="admin.php">
                                <i class="fas fa-shield-alt"></i> Admin
                            </a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-danger ms-2" href="logout.php">Sair</a>
                    </li>
                <?php else: ?>
                    <!-- VISITANTE NÃO LOGADO -->
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Entrar</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-custom ms-2" href="cadastro.php">Cadastre-se</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<!-- FIM DO MENU NAVBAR -->

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Minhas Receitas</h2>
            <a href="nova_noticia.php" class="btn btn-custom"><i class="fas fa-plus"></i> Nova Receita</a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr><th>Título</th><th>Data</th><th>Ações</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($minhas as $n): ?>
                        <tr>
                            <td><?= htmlspecialchars($n['titulo']) ?></td>
                            <td><?= formatarData($n['data_publicacao']) ?></td>
                            <td>
                                <a href="editar_noticia.php?id=<?= $n['id'] ?>" class="btn btn-sm btn-warning text-white"><i class="fas fa-edit"></i></a>
                                <a href="excluir_noticia.php?id=<?= $n['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Excluir?')"><i class="fas fa-trash"></i></a>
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