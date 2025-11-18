<?php
session_start();
require 'config.php';

/*
 * 1) AÇÃO AJAX: ADICIONAR AO CARRINHO
 *    Chamado pelo fetch na index.php: cart.php?action=add&id=XX
 */
if (isset($_GET['action']) && $_GET['action'] === 'add' && isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    // Garante que o cupcake existe e está ativo
    $stmt = $pdo->prepare("SELECT id, name, price FROM cupcakes WHERE id = ? AND active = 1");
    $stmt->execute([$id]);
    $cup = $stmt->fetch(PDO::FETCH_ASSOC);

    header('Content-Type: application/json; charset=utf-8');

    if (!$cup) {
        http_response_code(404);
        echo json_encode([
            'status'  => 'error',
            'message' => 'Cupcake não encontrado'
        ]);
        exit;
    }

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (!isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] = [
            'id'       => (int)$cup['id'],
            'name'     => $cup['name'],
            'price'    => (float)$cup['price'],
            'quantity' => 0
        ];
    }

    $_SESSION['cart'][$id]['quantity']++;

    echo json_encode([
        'status'  => 'ok',
        'message' => 'Item adicionado'
    ]);
    exit;
}

/*
 * 2) AÇÕES NORMAIS NA PÁGINA DO CARRINHO
 *    - remover item
 *    - limpar carrinho
 */
if (isset($_GET['action']) && $_GET['action'] === 'remove' && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
    header('Location: cart.php');
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'clear') {
    unset($_SESSION['cart']);
    header('Location: cart.php');
    exit;
}

/*
 * 3) DADOS PARA EXIBIÇÃO
 */
$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$cart_count = 0;
$total      = 0.0;

foreach ($cart_items as $item) {
    $qtd = (int)$item['quantity'];
    $cart_count += $qtd;
    $total      += $qtd * $item['price'];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cupland - Carrinho</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Fonte base -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Ícones (Instagram / WhatsApp) -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
          crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="site-wrapper">

    <!-- TOPO (mesmo da index) -->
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
                <a href="cart.php" class="nav-link nav-link-active" id="nav-cart">
                    Carrinho (<?php echo (int)$cart_count; ?>)
                </a>
                <a href="login.php" class="nav-link">Entrar</a>
                <a href="register.php" class="nav-btn nav-btn-outline">Cadastro</a>
            </nav>
        </div>
    </header>

    <!-- CONTEÚDO -->
    <main class="cupland-main">
        <div class="pattern-bg">
            <section class="catalog-shell">
                <header class="catalog-header">
                    <h1>Seu carrinho</h1>
                    <p>Confira os itens escolhidos antes de finalizar o pedido.</p>
                </header>

                <?php if (empty($cart_items)): ?>
                    <p>Seu carrinho está vazio.</p>
                    <p style="margin-top: 8px;">
                        <a href="index.php" class="nav-link" style="padding:0;">Voltar para o catálogo</a>
                    </p>
                <?php else: ?>
                    <table style="width:100%; border-collapse:collapse; margin-bottom:24px; font-size:0.95rem;">
                        <thead>
                        <tr style="text-align:left; border-bottom:1px solid #f0c7aa;">
                            <th style="padding:8px 4px;">Cupcake</th>
                            <th style="padding:8px 4px;">Quantidade</th>
                            <th style="padding:8px 4px;">Preço unitário</th>
                            <th style="padding:8px 4px;">Subtotal</th>
                            <th style="padding:8px 4px;"></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($cart_items as $item): ?>
                            <?php
                            $qtd = (int)$item['quantity'];
                            $sub = $qtd * $item['price'];
                            ?>
                            <tr style="border-bottom:1px solid #fde3cf;">
                                <td style="padding:8px 4px;"><?php echo htmlspecialchars($item['name']); ?></td>
                                <td style="padding:8px 4px;"><?php echo $qtd; ?></td>
                                <td style="padding:8px 4px;">
                                    R$ <?php echo number_format($item['price'], 2, ',', '.'); ?>
                                </td>
                                <td style="padding:8px 4px;">
                                    R$ <?php echo number_format($sub, 2, ',', '.'); ?>
                                </td>
                                <td style="padding:8px 4px;">
                                    <a href="cart.php?action=remove&id=<?php echo (int)$item['id']; ?>"
                                       class="nav-link"
                                       style="padding:0; color:#BF592B;">Remover</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>

                    <p style="font-weight:600; margin-bottom:16px;">
                        Total: R$ <?php echo number_format($total, 2, ',', '.'); ?>
                    </p>

                    <div style="display:flex; gap:12px; flex-wrap:wrap;">
    <a href="index.php" class="btn-primary" style="text-decoration:none;">
        Continuar comprando
    </a>

    <!-- Botão de fechar compra -->
    <a href="checkout.php" class="btn-primary"
       style="text-decoration:none; background:linear-gradient(135deg,#46b56a,#2f8b4a);">
        Fechar compra
    </a>

    <a href="cart.php?action=clear" class="btn-primary"
       style="text-decoration:none; background:linear-gradient(135deg,#c84c4c,#8b2f2f);">
        Limpar carrinho
    </a>
</div>

                <?php endif; ?>
            </section>
        </div>
    </main>

    <!-- RODAPÉ (mesmo da index) -->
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
