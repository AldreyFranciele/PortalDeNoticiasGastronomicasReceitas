<?php
require 'conexao.php';
require 'funcoes.php';

$sql = "SELECT n.*, u.nome as autor_nome FROM noticias n 
        JOIN usuarios u ON n.autor_id = u.id 
        ORDER BY n.data_publicacao DESC";
$noticias = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gastronomia & Receitas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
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

    <header class="hero text-center">
        <div class="container">
            <h1 class="display-3 fw-bold">Sabores do Mundo</h1>
            <p class="lead">As melhores receitas e novidades da culinária.</p>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="nova_noticia.php" class="btn btn-warning btn-lg mt-3 fw-bold shadow">Publicar Receita</a>
            <?php endif; ?>
        </div>
    </header>

    <div class="container mb-5">
        <h3 class="text-center mb-5 fw-bold">Últimas Publicações</h3>
        <div class="row">
            <?php foreach($noticias as $n): ?>
                <div class="col-md-4 mb-4">
                    <div class="card card-noticia shadow-sm">
                        <?php if($n['imagem']): ?>
                            <img src="<?= $n['imagem'] ?>" class="card-img-top" alt="<?= $n['titulo'] ?>">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/400x220?text=Sem+Imagem" class="card-img-top">
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold"><?= htmlspecialchars($n['titulo']) ?></h5>
                            <p class="text-muted small mb-2">
                                <i class="far fa-user"></i> <?= htmlspecialchars($n['autor_nome']) ?> &bull; 
                                <i class="far fa-clock"></i> <?= formatarData($n['data_publicacao']) ?>
                            </p>
                            <p class="card-text flex-grow-1"><?= resumoTexto($n['noticia']) ?></p>
                            <a href="noticia.php?id=<?= $n['id'] ?>" class="btn btn-outline-dark w-100 mt-3">Ler Receita</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-4">
        <p>&copy; 2023 Portal Gastronomia. Todos os direitos reservados.</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>