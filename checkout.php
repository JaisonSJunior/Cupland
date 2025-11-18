<?php
session_start();

// Se quiser, pode carregar config.php, mas aqui não fazemos query no banco
// require 'config.php';

// Itens do carrinho
$cart_items = $_SESSION['cart'] ?? [];

// Contador para o menu
$cart_count = 0;
if (!empty($cart_items)) {
    foreach ($cart_items as $item) {
        $cart_count += (int)($item['quantity'] ?? 0);
    }
}

// Se o usuário clicou em "Finalizar pedido"
$orderSuccess = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($cart_items)) {
    // Aqui você poderia gravar o pedido no banco
    // Por enquanto, só limpamos o carrinho
    unset($_SESSION['cart']);
    $cart_items = [];
    $cart_count = 0;
    $orderSuccess = true;
}

function money_br($value) {
    return number_format((float)$value, 2, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cupland - Checkout</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Fonte base -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Fonte da marca -->
    <style>
        @font-face {
            font-family: "MoreSugar";
            src: url("fonts/MoreSugar.ttf") format("truetype");
            font-weight: normal;
            font-style: normal;
        }
    </style>

    <!-- Ícones (Instagram / WhatsApp) -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
          crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="site-wrapper">

    <!-- TOPO -->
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
                    <h1>Checkout</h1>
                    <p>Confirme seus dados e finalize a compra dos seus cupcakes.</p>
                </header>

                <?php if ($orderSuccess): ?>
                    <p style="margin-bottom:18px; color:#2f8b4a; font-weight:600;">
                        Pedido realizado com sucesso! 🧁<br>
                        Você receberá seus cupcakes em breve.
                    </p>
                    <a href="index.php" class="btn-primary" style="text-decoration:none;">
                        Voltar ao catálogo
                    </a>

                <?php elseif (empty($cart_items)): ?>
                    <p>Seu carrinho está vazio.</p>
                    <a href="index.php" class="btn-primary" style="margin-top:12px; text-decoration:none;">
                        Voltar ao catálogo
                    </a>

                <?php else: ?>

                    <!-- Resumo dos itens -->
                    <div style="margin-bottom:24px;">
                        <h2 style="font-size:1.4rem; margin-bottom:10px; color:#BF592B;">Resumo do pedido</h2>
                        <div style="overflow-x:auto;">
                            <table style="width:100%; border-collapse:collapse; font-size:0.95rem;">
                                <thead>
                                <tr style="text-align:left; border-bottom:1px solid #f1c9aa;">
                                    <th style="padding:8px 4px;">Cupcake</th>
                                    <th style="padding:8px 4px;">Qtd.</th>
                                    <th style="padding:8px 4px;">Preço unit.</th>
                                    <th style="padding:8px 4px;">Subtotal</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                $total = 0;
                                foreach ($cart_items as $item):
                                    $name = $item['name'] ?? 'Cupcake';
                                    $qty  = (int)($item['quantity'] ?? 0);
                                    $price = (float)($item['price'] ?? 0);
                                    $sub = $qty * $price;
                                    $total += $sub;
                                    ?>
                                    <tr>
                                        <td style="padding:6px 4px;"><?php echo htmlspecialchars($name); ?></td>
                                        <td style="padding:6px 4px;"><?php echo $qty; ?></td>
                                        <td style="padding:6px 4px;">R$ <?php echo money_br($price); ?></td>
                                        <td style="padding:6px 4px;">R$ <?php echo money_br($sub); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                <tr style="border-top:1px solid #f1c9aa;">
                                    <td colspan="3" style="padding:8px 4px; text-align:right; font-weight:600;">
                                        Total:
                                    </td>
                                    <td style="padding:8px 4px; font-weight:700; color:#BF592B;">
                                        R$ <?php echo money_br($total); ?>
                                    </td>
                                </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- Dados simples do comprador -->
                    <form method="post" style="display:flex; flex-direction:column; gap:12px; max-width:420px;">
                        <h2 style="font-size:1.2rem; color:#BF592B;">Dados para entrega</h2>

                        <label style="font-size:0.95rem;">
                            Nome completo<br>
                            <input type="text" name="nome" required
                                   style="width:100%; padding:8px 10px; border-radius:8px; border:1px solid #f1c9aa;">
                        </label>

                        <label style="font-size:0.95rem;">
                            E-mail<br>
                            <input type="email" name="email" required
                                   style="width:100%; padding:8px 10px; border-radius:8px; border:1px solid #f1c9aa;">
                        </label>

                        <label style="font-size:0.95rem;">
                            Endereço<br>
                            <input type="text" name="endereco" required
                                   style="width:100%; padding:8px 10px; border-radius:8px; border:1px solid #f1c9aa;">
                        </label>

                        <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:10px;">
                            <button type="submit" class="btn-primary">
                                Finalizar pedido
                            </button>
                            <a href="cart.php" class="btn-primary" style="text-decoration:none; background:linear-gradient(135deg,#c4b04a,#8b7a2f);">
                                Voltar ao carrinho
                            </a>
                        </div>
                    </form>

                <?php endif; ?>
            </section>
        </div>
    </main>

    <!-- RODAPÉ -->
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
