<?php
session_start();
require 'config.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email !== '' && $password !== '') {
        $stmt = $pdo->prepare("SELECT id, name, email, password_hash FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id']   = (int)$user['id'];
            $_SESSION['user_name'] = $user['name'];
            header('Location: index.php');
            exit;
        } else {
            $erro = 'E-mail ou senha inválidos.';
        }
    } else {
        $erro = 'Preencha e-mail e senha.';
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
    <title>Cupland - Login</title>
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
                <a href="login.php" class="nav-link nav-link-active">Entrar</a>
                <a href="register.php" class="nav-btn nav-btn-outline">Cadastro</a>
            </nav>
        </div>
    </header>

    <main class="cupland-main">
        <div class="pattern-bg">
            <section class="catalog-shell">
                <header class="catalog-header">
                    <h1>Entrar</h1>
                    <p>Acesse sua conta para acompanhar pedidos.</p>
                </header>

                <?php if ($erro): ?>
                    <p style="color:#c84c4c; margin-bottom:16px;"><?php echo htmlspecialchars($erro); ?></p>
                <?php endif; ?>

                <form method="post" style="max-width:420px;">
                    <div style="margin-bottom:12px;">
                        <label for="email" style="display:block; margin-bottom:4px;">E-mail</label>
                        <input type="email" id="email" name="email"
                               style="width:100%; padding:8px; border-radius:8px; border:1px solid #f0c7aa;"
                               required>
                    </div>
                    <div style="margin-bottom:16px;">
                        <label for="password" style="display:block; margin-bottom:4px;">Senha</label>
                        <input type="password" id="password" name="password"
                               style="width:100%; padding:8px; border-radius:8px; border:1px solid #f0c7aa;"
                               required>
                    </div>

                    <button type="submit" class="btn-primary">Entrar</button>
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
