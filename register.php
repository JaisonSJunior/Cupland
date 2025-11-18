<?php
session_start();
require 'config.php';

$erro  = '';
$okMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $pass1    = trim($_POST['password'] ?? '');
    $pass2    = trim($_POST['password_confirm'] ?? '');

    if ($name === '' || $email === '' || $pass1 === '' || $pass2 === '') {
        $erro = 'Preencha todos os campos.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'E-mail inválido.';
    } elseif ($pass1 !== $pass2) {
        $erro = 'As senhas não conferem.';
    } else {
        // Verifica se já existe
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $erro = 'Já existe uma conta com esse e-mail.';
        } else {
            $hash = password_hash($pass1, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $hash]);
            $okMsg = 'Conta criada com sucesso! Você já pode fazer login.';
        }
    }
}

$cart_count = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += (int)$item['quantity'];
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cupland - Cadastro</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
          crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="site-wrapper">

    <header class="cupland-header">
        <div class="header-inner">
            <div class="brand-group">
                <img src="images/logotipo.png" alt="Logo Cupland" class="brand-logo">
                <div class="brand-text">
                    <span class="brand-name">Cupland</span>
                    <span class="brand-tagline">cupcakes feitos com carinho</span>
                </div>
            </div>
            <nav class="main-nav">
                <span class="nav-greeting">Bem-vindo(a) visitante</span>
                <a href="index.php" class="nav-link">Catálogo</a>
                <a href="cart.php" class="nav-link" id="nav-cart">
                    Carrinho (<?php echo (int)$cart_count; ?>)
                </a>
                <a href="login.php" class="nav-link">Entrar</a>
                <a href="register.php" class="nav-btn nav-btn-outline nav-link-active">Cadastro</a>
            </nav>
        </div>
    </header>

    <main class="cupland-main">
        <div class="pattern-bg">
            <section class="catalog-shell">
                <header class="catalog-header">
                    <h1>Criar nova conta</h1>
                    <p>Cadastre-se para salvar seus dados e acompanhar pedidos.</p>
                </header>

                <?php if ($erro): ?>
                    <p style="color:#c84c4c; margin-bottom:16px;"><?php echo htmlspecialchars($erro); ?></p>
                <?php elseif ($okMsg): ?>
                    <p style="color:#2f8b4a; margin-bottom:16px;"><?php echo htmlspecialchars($okMsg); ?></p>
                <?php endif; ?>

                <form method="post" style="max-width:520px;">
                    <div style="margin-bottom:12px;">
                        <label for="name" style="display:block; margin-bottom:4px;">Nome</label>
                        <input type="text" id="name" name="name"
                               style="width:100%; padding:8px; border-radius:8px; border:1px solid #f0c7aa;"
                               required>
                    </div>
                    <div style="margin-bottom:12px;">
                        <label for="email" style="display:block; margin-bottom:4px;">E-mail</label>
                        <input type="email" id="email" name="email"
                               style="width:100%; padding:8px; border-radius:8px; border:1px solid #f0c7aa;"
                               required>
                    </div>
                    <div style="margin-bottom:12px;">
                        <label for="password" style="display:block; margin-bottom:4px;">Senha</label>
                        <input type="password" id="password" name="password"
                               style="width:100%; padding:8px; border-radius:8px; border:1px solid #f0c7aa;"
                               required>
                    </div>
                    <div style="margin-bottom:16px;">
                        <label for="password_confirm" style="display:block; margin-bottom:4px;">Confirmar senha</label>
                        <input type="password" id="password_confirm" name="password_confirm"
                               style="width:100%; padding:8px; border-radius:8px; border:1px solid #f0c7aa;"
                               required>
                    </div>

                    <button type="submit" class="btn-primary">Cadastrar</button>
                </form>
            </section>
        </div>
    </main>

    <footer class="cupland-footer">
        <p>Projeto acadêmico do Jaison - Cupland</p>
        <p>Rua dos Cupcakes, 123 – Doceville / PR</p>
        <p class="footer-contact">
            <span class="footer-item">
                <span class="footer-icon-circle insta">
                    <i class="fab fa-instagram"></i>
                </span>
                Instagram: @cupland
            </span>
            <span class="footer-separator">·</span>
            <span class="footer-item">
                <span class="footer-icon-circle whats">
                    <i class="fab fa-whatsapp"></i>
                </span>
                WhatsApp: (41) 99999-9999
            </span>
            <span class="footer-separator">·</span>
            <span class="footer-item">
                E-mail: jaison@alunos.utfpr.edu.br
            </span>
        </p>
    </footer>
</div>
</body>
</html>
