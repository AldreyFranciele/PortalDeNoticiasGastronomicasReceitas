<?php
require 'conexao.php';
require 'funcoes.php';

$mensagem_enviada = false;
$erro = false;

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $assunto = $_POST['assunto'];
    $mensagem = $_POST['mensagem'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO contatos (nome, email, assunto, mensagem) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nome, $email, $assunto, $mensagem]);
        $mensagem_enviada = true;
    } catch(PDOException $e) {
        $erro = true;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Contato - Gastronomia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .contato-hero {
            background: linear-gradient(135deg, #ff6b6b 0%, #feca57 100%);
            color: white;
            padding: 80px 0;
            margin-bottom: 50px;
        }
        .card-contato {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        .info-box {
            background: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 30px;
            transition: transform 0.3s;
        }
        .info-box:hover {
            transform: translateY(-5px);
        }
        .info-box i {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 15px;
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

    <header class="contato-hero text-center">
        <div class="container">
            <h1 class="display-4 fw-bold">Entre em Contato</h1>
            <p class="lead">Estamos aqui para ouvir você!</p>
        </div>
    </header>

    <div class="container mb-5">
        <div class="row mb-5">
            <div class="col-md-4">
                <div class="info-box shadow-sm">
                    <i class="fas fa-map-marker-alt"></i>
                    <h5>Endereço</h5>
                    <p class="text-muted">Rua da Gastronomia, 123<br>São Paulo, SP</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-box shadow-sm">
                    <i class="fas fa-envelope"></i>
                    <h5>Email</h5>
                    <p class="text-muted">contato@gastronomia.com<br>suporte@gastronomia.com</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-box shadow-sm">
                    <i class="fas fa-phone"></i>
                    <h5>Telefone</h5>
                    <p class="text-muted">(11) 99999-9999<br>(11) 3333-3333</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card card-contato p-4 p-md-5">
                    <h3 class="text-center mb-4">Envie sua Mensagem</h3>
                    
                    <?php if($mensagem_enviada): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> Mensagem enviada com sucesso! Entraremos em contato em breve.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if($erro): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle"></i> Erro ao enviar mensagem. Tente novamente.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nome</label>
                                <input type="text" name="nome" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Assunto</label>
                            <input type="text" name="assunto" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mensagem</label>
                            <textarea name="mensagem" class="form-control" rows="6" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-custom w-100 py-3">
                            <i class="fas fa-paper-plane"></i> Enviar Mensagem
                        </button>
                    </form>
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