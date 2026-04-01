<?php
require 'funcoes.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Quem Somos - Gastronomia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .sobre-hero {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 100px 0;
            margin-bottom: 60px;
        }
        .valores-card {
            border: none;
            border-radius: 20px;
            padding: 40px 30px;
            text-align: center;
            background: white;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            transition: transform 0.3s;
            height: 100%;
        }
        .valores-card:hover {
            transform: translateY(-10px);
        }
        .valores-card i {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 20px;
        }
        .equipe-img {
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
        }
        .stats-box {
            background: linear-gradient(135deg, #ff6b6b 0%, #feca57 100%);
            color: white;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
        }
        .stats-box h3 {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 10px;
        }
    </style>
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

    <header class="sobre-hero text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">Quem Somos</h1>
            <p class="lead fs-4">Conheça a história do nosso portal de gastronomia</p>
        </div>
    </header>

    <div class="container mb-5">
        <div class="row align-items-center mb-5">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="https://images.unsplash.com/photo-1556910103-1c02745a30bf?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
                     alt="Nossa Cozinha" class="img-fluid equipe-img">
            </div>
            <div class="col-lg-6">
                <h2 class="mb-4">Nossa História</h2>
                <p class="lead text-muted">O Portal Gastronomia nasceu da paixão pela culinária e do desejo de compartilhar receitas incríveis com o mundo.</p>
                <p>Desde 2020, nos dedicamos a trazer as melhores receitas, dicas culinárias e novidades do mundo gastronômico. Nossa missão é inspirar pessoas a explorarem novos sabores e desenvolverem suas habilidades na cozinha.</p>
                <p>Acreditamos que cozinhar é uma forma de arte e que cada prato conta uma história. Por isso, trabalhamos com uma equipe de chefs e entusiastas da culinária para trazer conteúdo de qualidade e acessível para todos.</p>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-12 text-center mb-5">
                <h2 class="display-5 fw-bold">Nossos Valores</h2>
                <p class="lead text-muted">O que nos move todos os dias</p>
            </div>
            <div class="col-md-4 mb-4">
                <div class="valores-card">
                    <i class="fas fa-heart"></i>
                    <h4>Paixão</h4>
                    <p class="text-muted">Amamos o que fazemos e isso se reflete em cada receita que compartilhamos.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="valores-card">
                    <i class="fas fa-users"></i>
                    <h4>Comunidade</h4>
                    <p class="text-muted">Valorizamos nossa comunidade de food lovers e estamos sempre ouvindo você.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="valores-card">
                    <i class="fas fa-award"></i>
                    <h4>Qualidade</h4>
                    <p class="text-muted">Compromisso com receitas testadas e conteúdo de alta qualidade.</p>
                </div>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-md-3 mb-4">
                <div class="stats-box">
                    <h3>500+</h3>
                    <p class="mb-0">Receitas</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stats-box">
                    <h3>10k+</h3>
                    <p class="mb-0">Usuários</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stats-box">
                    <h3>50+</h3>
                    <p class="mb-0">Colaboradores</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stats-box">
                    <h3>3+</h3>
                    <p class="mb-0">Anos de História</p>
                </div>
            </div>
        </div>

        <div class="row align-items-center">
            <div class="col-lg-6 order-lg-2 mb-4 mb-lg-0">
                <img src="https://images.unsplash.com/photo-1556910103-1c02745a30bf?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
                     alt="Nossa Equipe" class="img-fluid equipe-img">
            </div>
            <div class="col-lg-6 order-lg-1">
                <h2 class="mb-4">Junte-se a Nós!</h2>
                <p class="lead text-muted">Faça parte da nossa comunidade gastronômica</p>
                <p>Se você ama cozinhar e quer compartilhar suas receitas com milhares de pessoas, cadastre-se agora mesmo! Você poderá publicar suas criações, interagir com outros food lovers e fazer parte de uma comunidade apaixonada por gastronomia.</p>
                <div class="mt-4">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="dashboard.php" class="btn btn-custom btn-lg me-3">
                            <i class="fas fa-plus"></i> Publicar Receita
                        </a>
                    <?php else: ?>
                        <a href="cadastro.php" class="btn btn-custom btn-lg me-3">
                            <i class="fas fa-user-plus"></i> Criar Conta
                        </a>
                    <?php endif; ?>
                    <a href="contato.php" class="btn btn-outline-dark btn-lg">
                        <i class="fas fa-envelope"></i> Fale Conosco
                    </a>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-4">
        <p>&copy; 2023 Portal Gastronomia. Todos os direitos reservados.</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>