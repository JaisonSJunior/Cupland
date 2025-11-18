<?php
session_start();
$order_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cupland - Catálogo</title>

    <!-- Google Fonts Cupland -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700&family=Quicksand:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header><h1>Pedido realizado</h1></header>
<nav>
    <a href="index.php">Catálogo</a> |
    <a href="cart.php">Carrinho</a>
</nav>
<div class="container">
    <h2>Obrigada pelo pedido!</h2>
    <?php if ($order_id): ?>
        <p>Seu número de pedido é <strong>#<?php echo $order_id; ?></strong>.</p>
    <?php endif; ?>
    <p>Este é um sistema acadêmico, o pagamento será combinado fora da aplicação.</p>
</div>
</body>
</html>
