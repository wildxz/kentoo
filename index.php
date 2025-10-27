<?php
require_once 'config.php';
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="<?php echo BASEURL ?>/icon/icon.ico" rel="icon">
    <title>Order Produk - Toko Online</title>
    <link href="<?php echo BASEURL ?>/bahan/style.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header>
            <h1><img src="icon/header.png" alt="KENTO" class="logo-image"></h1>
            <p class="subtitle">Pesan produk favorit kamu dengan mudah!</p>
        </header>

        <div class="main-content">
            <div class="section">
                <h2 class="section-title">Pilih Produk</h2>
                <div class="products-grid" id="productsContainer"></div>
            </div>

            <div>
                <div class="section">
                    <h2 class="section-title">Keranjang Belanja</h2>
                    <div id="cartItems"></div>
                    <div class="cart-total" id="cartTotal" style="display: none;">
                        <span class="cart-total-label">Total:</span>
                        <span class="cart-total-amount" id="totalAmount">Rp 0</span>
                    </div>
                </div>
                
                <button class="btn btn-primary" id="submitOrder" style="margin-top: 16px;" onclick="submitToCheckout()" disabled>
                    Checkout
                </button>
                <form id="checkoutForm" action="app/checkout.php" method="POST" style="display: none;">
                    <input type="hidden" name="cartData" id="cartDataInput">
                </form>
            </div>
        </div>
    </div>
    <script src="<?php echo BASEURL ?>/bahan/main.js"></script>
</body>
</html>