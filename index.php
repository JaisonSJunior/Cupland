<?php
session_start();
require 'config.php';

// Cupcakes ativos
$stmt = $pdo->query("SELECT id, name, description, price, image_url FROM cupcakes WHERE active = 1");
$cupcakes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Itens do carrinho
$cart_count = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += (int) $item['quantity'];
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cupland - Catálogo de Cupcakes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Fonte base -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Fonte da marca: More Sugar (arquivo na pasta fonts/) -->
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

    <!-- Estilos -->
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
                <a href="index.php" class="nav-link nav-link-active">Catálogo</a>
                <a href="cart.php" class="nav-link" id="nav-cart">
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
                    <h1>Catálogo de Cupcakes</h1>
                    <p>Escolha seus sabores favoritos e adicione ao carrinho.</p>
                </header>

                <!-- Toast de feedback -->
                <div id="toast" class="toast" aria-live="polite"></div>

                <div class="cupcake-grid">
                    <?php
                    // imagens genéricas para futuros cupcakes SEM imagem
                    $fallbackImages = [
                        'images/cupcakegenerico1.png',
                        'images/cupcakegenerico2.png'
                    ];
                    $fallbackIndex = 0;

                    if (count($cupcakes) === 0): ?>
                        <p>Não há cupcakes cadastrados ainda.</p>
                    <?php else:
                        foreach ($cupcakes as $cup):

                            // imagem vinda do banco
                            $img = trim($cup['image_url'] ?? '');

                            // SE não tiver imagem cadastrada, usa as genéricas alternando
                            if ($img === '') {
                                $img = $fallbackImages[$fallbackIndex % count($fallbackImages)];
                                $fallbackIndex++;
                            }
                            ?>
                            <article class="cupcake-card">
                                <div class="cupcake-visual">
                                    <div class="cupcake-icon-wrapper">
                                        <img
                                            src="<?php echo htmlspecialchars($img); ?>"
                                            alt="Cupcake <?php echo htmlspecialchars($cup['name']); ?>"
                                            class="cupcake-icon"
                                        >
                                    </div>
                                </div>

                                <div class="cupcake-info">
                                    <h2 class="cupcake-name">
                                        <?php echo htmlspecialchars($cup['name']); ?>
                                    </h2>
                                    <p class="cupcake-desc">
                                        <?php echo htmlspecialchars($cup['description']); ?>
                                    </p>

                                    <div class="cupcake-footer">
                                        <span class="cupcake-price">
                                            R$ <?php echo number_format($cup['price'], 2, ',', '.'); ?>
                                        </span>

                                        <button
                                            class="btn-primary add-to-cart"
                                            type="button"
                                            data-id="<?php echo (int)$cup['id']; ?>"
                                            data-name="<?php echo htmlspecialchars($cup['name']); ?>"
                                        >
                                            <span class="btn-primary-label">Adicionar ao carrinho</span>
                                        </button>
                                    </div>
                                </div>
                            </article>
                            <?php
                        endforeach;
                    endif;
                    ?>
                </div>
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

</div><!-- /.site-wrapper -->

<script>
// Feedback visual ao adicionar ao carrinho
document.addEventListener('DOMContentLoaded', function () {
    const buttons  = document.querySelectorAll('.add-to-cart');
    const toast    = document.getElementById('toast');
    const cartLink = document.getElementById('nav-cart');

    function showToast(message) {
        toast.textContent = message;
        toast.classList.add('toast-visible');
        setTimeout(() => {
            toast.classList.remove('toast-visible');
        }, 2500);
    }

    function incrementCartCounter() {
        if (!cartLink) return;
        const match = cartLink.textContent.match(/\((\d+)\)/);
        let count = match ? parseInt(match[1], 10) : 0;
        count++;
        cartLink.textContent = 'Carrinho (' + count + ')';
        cartLink.classList.add('nav-cart-pulse');
        setTimeout(() => cartLink.classList.remove('nav-cart-pulse'), 600);
    }

    buttons.forEach(btn => {
        btn.addEventListener('click', function () {
            const id   = this.dataset.id;
            const name = this.dataset.name || 'Cupcake';

            fetch('cart.php?action=add&id=' + encodeURIComponent(id))
                .then(resp => resp.ok ? resp.text() : Promise.reject())
                .then(() => {
                    showToast(name + ' adicionado ao carrinho 🧁');
                    incrementCartCounter();

                    this.classList.add('btn-primary-added');
                    const label = this.querySelector('.btn-primary-label');
                    if (label) label.textContent = 'Adicionado!';
                    setTimeout(() => {
                        this.classList.remove('btn-primary-added');
                        if (label) label.textContent = 'Adicionar ao carrinho';
                    }, 1500);
                })
                .catch(() => {
                    showToast('Não foi possível adicionar ao carrinho. Tente novamente.');
                });
        });
    });
});
</script>

</body>
</html>
