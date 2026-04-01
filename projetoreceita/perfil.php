<?php
require 'conexao.php';
require 'funcoes.php';
verificaLogin();

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$user_id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

$mensagem = '';
$tipo_mensagem = '';

// === ATUALIZAR DADOS PESSOAIS ===
if(isset($_POST['atualizar_dados'])) {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    
    try {
        $stmt = $pdo->prepare("UPDATE usuarios SET nome = ?, email = ? WHERE id = ?");
        $stmt->execute([$nome, $email, $user_id]);
        $_SESSION['user_nome'] = $nome;
        $mensagem = '✅ Dados atualizados com sucesso!';
        $tipo_mensagem = 'success';
        $usuario['nome'] = $nome;
        $usuario['email'] = $email;
    } catch(PDOException $e) {
        $mensagem = '❌ Erro: Este email já está em uso.';
        $tipo_mensagem = 'danger';
    }
}

// === ALTERAR SENHA ===
if(isset($_POST['atualizar_senha'])) {
    $senha_atual = $_POST['senha_atual'];
    $nova_senha = $_POST['nova_senha'];
    $confirmar_senha = $_POST['confirmar_senha'];
    
    if(!password_verify($senha_atual, $usuario['senha'])) {
        $mensagem = '❌ Senha atual incorreta.';
        $tipo_mensagem = 'danger';
    } elseif($nova_senha !== $confirmar_senha) {
        $mensagem = '❌ As novas senhas não coincidem.';
        $tipo_mensagem = 'warning';
    } elseif(strlen($nova_senha) < 6) {
        $mensagem = '❌ A senha deve ter pelo menos 6 caracteres.';
        $tipo_mensagem = 'warning';
    } else {
        $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE usuarios SET senha = ? WHERE id = ?");
        $stmt->execute([$senha_hash, $user_id]);
        $mensagem = '✅ Senha alterada com sucesso!';
        $tipo_mensagem = 'success';
    }
}

// === EXCLUIR CONTA (apenas usuários comuns) ===
if(isset($_POST['excluir_conta'])) {
    $senha_confirm = $_POST['senha_confirm_excluir'];
    
    if(password_verify($senha_confirm, $usuario['senha'])) {
        $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
        $stmt->execute([$user_id]);
        session_destroy();
        header("Location: index.php?msg=conta_excluida");
        exit;
    } else {
        $mensagem = '❌ Senha incorreta. Conta não excluída.';
        $tipo_mensagem = 'danger';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil - Gastronomia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .perfil-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0 100px;
            margin-bottom: 40px;
        }
        .perfil-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .user-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff6b6b 0%, #feca57 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2.5rem;
            font-weight: bold;
            color: white;
        }
        .nav-pills .nav-link {
            color: var(--dark);
            border-radius: 12px;
            padding: 12px 20px;
            margin-bottom: 8px;
            font-weight: 500;
        }
        .nav-pills .nav-link.active {
            background: linear-gradient(135deg, #ff6b6b 0%, #feca57 100%);
            color: white;
        }
        .nav-pills .nav-link i { margin-right: 8px; width: 20px; }
        .tab-content { padding: 25px; }
        .form-label { font-weight: 500; }
        .btn-custom {
            background: linear-gradient(135deg, #ff6b6b 0%, #feca57 100%);
            color: white; border: none; border-radius: 50px;
            padding: 10px 30px; font-weight: 600;
        }
        .btn-custom:hover { transform: translateY(-2px); color: white; }
        .admin-badge {
            background: linear-gradient(45deg, #ff6b6b, #feca57);
            color: white; padding: 5px 15px;
            border-radius: 20px; font-size: 0.75rem; font-weight: 600;
        }
        .danger-zone {
            border: 2px solid #ff6b6b; border-radius: 15px;
            padding: 25px; background: #fff5f5;
        }
        .info-item {
            display: flex;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }
        .info-item:last-child { border-bottom: none; }
        .info-item i {
            width: 30px;
            color: var(--primary);
            font-size: 1.1rem;
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-utensils"></i> Gastronomia</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="index.php">Início</a></li>
                    <li class="nav-item"><a class="nav-link" href="quem-somos.php">Quem Somos</a></li>
                    <li class="nav-item"><a class="nav-link" href="contato.php">Contato</a></li>
                    <li class="nav-item"><a class="nav-link active" href="perfil.php">Meu Perfil</a></li>
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Painel</a></li>
                    <?php if(isset($_SESSION['user_nivel']) && $_SESSION['user_nivel'] == 2): ?>
                        <li class="nav-item"><a class="nav-link text-danger fw-bold" href="admin.php"><i class="fas fa-shield-alt"></i> Admin</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a class="btn btn-outline-danger ms-2" href="logout.php">Sair</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HEADER -->
    <header class="perfil-header text-center">
        <div class="container">
            <h1 class="display-5 fw-bold mb-2">Meu Perfil</h1>
            <p class="lead opacity-90">Gerencie suas informações</p>
        </div>
    </header>

    <div class="container mb-5">
        <!-- Mensagens de Feedback -->
        <?php if($mensagem): ?>
            <div class="alert alert-<?php echo $tipo_mensagem; ?> alert-dismissible fade show shadow-sm" role="alert">
                <?php echo $mensagem; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- COLUNA ESQUERDA: INFO DO USUÁRIO -->
            <div class="col-lg-4 mb-4">
                <div class="card perfil-card text-center p-4">
                    <!-- Avatar com inicial do nome -->
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($usuario['nome'], 0, 1)); ?>
                    </div>
                    
                    <h4 class="mt-3 fw-bold"><?php echo htmlspecialchars($usuario['nome']); ?></h4>
                    <p class="text-muted mb-3"><?php echo htmlspecialchars($usuario['email']); ?></p>
                    
                    <span class="admin-badge mb-3">
                        <?php echo ($usuario['nivel'] == 2) ? '👑 Administrador' : '👤 Usuário'; ?>
                    </span>
                    
                    <div class="info-item">
                        <i class="far fa-calendar-alt"></i>
                        <span class="text-muted">Membro desde</span>
                        <span class="ms-auto fw-bold"><?php echo date('d/m/Y', strtotime($usuario['criado_em'])); ?></span>
                    </div>
                    
                    <?php
                    $stmt_stats = $pdo->prepare("SELECT COUNT(*) as total FROM noticias WHERE autor_id = ?");
                    $stmt_stats->execute([$user_id]);
                    $total_noticias = $stmt_stats->fetch(PDO::FETCH_ASSOC)['total'];
                    ?>
                    <div class="info-item">
                        <i class="fas fa-utensils"></i>
                        <span class="text-muted">Receitas publicadas</span>
                        <span class="ms-auto fw-bold"><?php echo $total_noticias; ?></span>
                    </div>
                </div>
            </div>

            <!-- COLUNA DIREITA: ABAS DE EDIÇÃO -->
            <div class="col-lg-8">
                <div class="card perfil-card">
                    <div class="card-body">
                        <!-- Navegação das Abas -->
                        <ul class="nav nav-pills mb-3 flex-column flex-md-row" id="perfilTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="dados-tab" data-bs-toggle="pill" data-bs-target="#dados" type="button">
                                    <i class="fas fa-user-edit"></i> Dados Pessoais
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="senha-tab" data-bs-toggle="pill" data-bs-target="#senha" type="button">
                                    <i class="fas fa-key"></i> Segurança
                                </button>
                            </li>
                            <?php if($usuario['nivel'] != 2): ?>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link text-danger" id="excluir-tab" data-bs-toggle="pill" data-bs-target="#excluir" type="button">
                                    <i class="fas fa-trash-alt"></i> Excluir Conta
                                </button>
                            </li>
                            <?php endif; ?>
                        </ul>

                        <!-- Conteúdo das Abas -->
                        <div class="tab-content" id="perfilTabContent">
                            
                            <!-- ABA 1: DADOS PESSOAIS -->
                            <div class="tab-pane fade show active" id="dados" role="tabpanel">
                                <h5 class="mb-4 fw-bold">✏️ Editar Informações</h5>
                                <form method="POST">
                                    <div class="mb-3">
                                        <label class="form-label">Nome Completo</label>
                                        <input type="text" name="nome" class="form-control form-control-lg" 
                                               value="<?php echo htmlspecialchars($usuario['nome']); ?>" required>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control form-control-lg" 
                                               value="<?php echo htmlspecialchars($usuario['email']); ?>" required>
                                    </div>
                                    <button type="submit" name="atualizar_dados" class="btn btn-custom">
                                        <i class="fas fa-save"></i> Salvar Alterações
                                    </button>
                                </form>
                            </div>

                            <!-- ABA 2: SEGURANÇA/SENHA -->
                            <div class="tab-pane fade" id="senha" role="tabpanel">
                                <h5 class="mb-4 fw-bold">🔐 Alterar Senha</h5>
                                <form method="POST">
                                    <div class="mb-3">
                                        <label class="form-label">Senha Atual</label>
                                        <input type="password" name="senha_atual" class="form-control form-control-lg" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Nova Senha</label>
                                        <input type="password" name="nova_senha" class="form-control form-control-lg" 
                                               placeholder="Mínimo 6 caracteres" required minlength="6">
                                        <div class="form-text">Use letras, números e símbolos para maior segurança.</div>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label">Confirmar Nova Senha</label>
                                        <input type="password" name="confirmar_senha" class="form-control form-control-lg" required>
                                    </div>
                                    <button type="submit" name="atualizar_senha" class="btn btn-custom">
                                        <i class="fas fa-key"></i> Alterar Senha
                                    </button>
                                </form>
                            </div>

                            <!-- ABA 3: EXCLUIR CONTA (apenas usuários comuns) -->
                            <?php if($usuario['nivel'] != 2): ?>
                            <div class="tab-pane fade" id="excluir" role="tabpanel">
                                <div class="danger-zone">
                                    <h5 class="mb-3 fw-bold text-danger">⚠️ Zona de Perigo</h5>
                                    <p class="text-muted mb-4">Esta ação é irreversível. Todos os seus dados e receitas serão excluídos permanentemente.</p>
                                    
                                    <form method="POST" onsubmit="return confirm('TEM CERTEZA? Esta ação não pode ser desfeita.');">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Digite sua senha para confirmar</label>
                                            <input type="password" name="senha_confirm_excluir" class="form-control" required>
                                        </div>
                                        <button type="submit" name="excluir_conta" class="btn btn-danger">
                                            <i class="fas fa-exclamation-triangle"></i> Excluir Minha Conta Permanentemente
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="bg-dark text-white text-center py-4 mt-auto">
        <p class="mb-0">&copy; 2023 Portal Gastronomia. Todos os direitos reservados.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>