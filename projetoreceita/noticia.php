<?php
require 'conexao.php';
require 'funcoes.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT n.*, u.nome as autor_nome, u.foto_perfil FROM noticias n JOIN usuarios u ON n.autor_id = u.id WHERE n.id = ?");
$stmt->execute([$id]);
$n = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$n) {
    die("<div class='container mt-5'><div class='alert alert-danger'>Notícia não encontrada. <a href='index.php'>Voltar ao início</a></div></div>");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($n['titulo']) ?> - Gastronomia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .noticia-header {
            background: linear-gradient(135deg, #ff6b6b 0%, #feca57 100%);
            color: white;
            padding: 80px 0;
            margin-bottom: 50px;
        }
        .noticia-img {
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            max-height: 500px;
            object-fit: cover;
        }
        .autor-box {
            display: flex;
            align-items: center;
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }
        .autor-img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 15px;
        }
        .conteudo-noticia {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #333;
        }
        .conteudo-noticia p {
            margin-bottom: 20px;
        }
        .tags-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 15px;
            margin-top: 30px;
        }
        .btn-voltar {
            background: white;
            color: var(--primary);
            border: 2px solid var(--primary);
            border-radius: 50px;
            padding: 10px 30px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-voltar:hover {
            background: var(--primary);
            color: white;
        }
        .compartilhar-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            color: white;
            transition: transform 0.3s;
        }
        .compartilhar-btn:hover {
            transform: scale(1.1);
        }
        .facebook { background: #3b5998; }
        .whatsapp { background: #25d366; }
        .twitter { background: #1da1f2; }
    </style>
</head>
<body>

    <!-- MENU NAVBAR -->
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
    <!-- FIM MENU NAVBAR -->

    <!-- Header da Notícia -->
    <header class="noticia-header text-center">
        <div class="container">
            <a href="index.php" class="btn btn-voltar mb-4">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
            <h1 class="display-5 fw-bold mb-3"><?= htmlspecialchars($n['titulo']) ?></h1>
            <p class="lead opacity-75">
                <i class="far fa-calendar-alt"></i> Publicado em <?= formatarData($n['data_publicacao']) ?>
            </p>
        </div>
    </header>

    <!-- Conteúdo da Notícia -->
    <div class="container mb-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                
                <!-- Imagem da Notícia -->
                <?php if($n['imagem']): ?>
                    <img src="<?= htmlspecialchars($n['imagem']) ?>" alt="<?= htmlspecialchars($n['titulo']) ?>" class="img-fluid noticia-img w-100 mb-4">
                <?php endif; ?>

                <!-- Autor -->
                <div class="autor-box">
                    <img src="<?= $n['foto_perfil'] ? $n['foto_perfil'] : 'https://via.placeholder.com/60?text=' . strtoupper(substr($n['autor_nome'], 0, 1)) ?>" 
                         alt="<?= htmlspecialchars($n['autor_nome']) ?>" class="autor-img">
                    <div>
                        <h6 class="mb-0 fw-bold">Publicado por</h6>
                        <p class="mb-0 text-muted"><?= htmlspecialchars($n['autor_nome']) ?></p>
                    </div>
                    <?php if(isset($_SESSION['user_id']) && ($_SESSION['user_id'] == $n['autor_id'] || $_SESSION['user_nivel'] == 2)): ?>
                        <div class="ms-auto">
                            <a href="editar_noticia.php?id=<?= $n['id'] ?>" class="btn btn-warning btn-sm text-white">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                            <a href="excluir_noticia.php?id=<?= $n['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja excluir esta notícia?')">
                                <i class="fas fa-trash"></i> Excluir
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Conteúdo -->
                <div class="card border-0 shadow-sm p-4 p-md-5">
                    <div class="conteudo-noticia">
                        <?= nl2br(htmlspecialchars($n['noticia'])) ?>
                    </div>
                </div>

                <!-- Compartilhar -->
                <div class="tags-box mt-4">
                    <h6 class="mb-3"><i class="fas fa-share-alt"></i> Compartilhar esta receita:</h6>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode('http://localhost/projetoreceita/noticia.php?id='.$n['id']) ?>" 
                       target="_blank" class="compartilhar-btn facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://wa.me/?text=<?= urlencode('Confira esta receita: ' . $n['titulo'] . ' - http://localhost/projetoreceita/noticia.php?id='.$n['id']) ?>" 
                       target="_blank" class="compartilhar-btn whatsapp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                    <a href="https://twitter.com/intent/tweet?url=<?= urlencode('http://localhost/projetoreceita/noticia.php?id='.$n['id']) ?>&text=<?= urlencode($n['titulo']) ?>" 
                       target="_blank" class="compartilhar-btn twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                </div>

                <!-- Mais Receitas -->
                <div class="mt-5">
                    <h4 class="mb-4">🍴 Mais Receitas</h4>
                    <div class="row">
                        <?php
                        $stmt_outras = $pdo->prepare("SELECT * FROM noticias WHERE id != ? ORDER BY RAND() LIMIT 3");
                        $stmt_outras->execute([$n['id']]);
                        $outras = $stmt_outras->fetchAll(PDO::FETCH_ASSOC);
                        foreach($outras as $outra):
                        ?>
                            <div class="col-md-4 mb-3">
                                <div class="card card-noticia shadow-sm">
                                    <?php if($outra['imagem']): ?>
                                        <img src="<?= htmlspecialchars($outra['imagem']) ?>" class="card-img-top" alt="<?= htmlspecialchars($outra['titulo']) ?>">
                                    <?php else: ?>
                                        <img src="https://via.placeholder.com/400x220?text=Receita" class="card-img-top">
                                    <?php endif; ?>
                                    <div class="card-body">
                                        <h6 class="card-title fw-bold"><?= htmlspecialchars($outra['titulo']) ?></h6>
                                        <a href="noticia.php?id=<?= $outra['id'] ?>" class="btn btn-outline-dark btn-sm w-100">Ver Receita</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4">
        <p class="mb-0">&copy; 2023 Portal Gastronomia. Todos os direitos reservados.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>