<?php

require_once '../config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('location:' . BASEURL . '/index.php');
    exit;
}

$checkoutData = $_POST;
$cartData = isset($_POST['cartData']) ? json_decode($_POST['cartData'], true) : null;

if (!$cartData) {
    header('location:' . BASEURL . '/index.php');
    exit;
}

$checkoutData = [
    'name' => isset($_POST['name']) ? $_POST['name'] : '',
    'phone' => isset($_POST['phone']) ? $_POST['phone'] : '',
    'address' => isset($_POST['address']) ? $_POST['address'] : '',
    'locationType' => isset($_POST['locationType']) ? $_POST['locationType'] : '',
    'grade' => isset($_POST['grade']) ? $_POST['grade'] : '',
    'className' => isset($_POST['className']) ? $_POST['className'] : ''
];

if (empty($checkoutData['name']) || empty($checkoutData['phone'])) {
    header('Location: ' . BASEURL . '/index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Metode Pembayaran</title>
    <link href='<?php echo BASEURL; ?>/icon/icon.ico' rel="icon">
    <link href='<?php echo BASEURL; ?>/bahan/style.css' rel="stylesheet">
</head>
<body>
    <div class="container">
        <header>
            <img src="https://i.imgur.com/your-logo.png" alt="SobatBanget.id" class="logo-image">
            <p class="subtitle">Pilih Metode Pembayaran</p>
        </header>

        <div class="main-content">
            <div class="section checkout-form">
                <h2 class="section-title">Metode Pembayaran</h2>
                
                <form id="paymentForm">
                    <!-- Transfer Bank -->
                    <div class="payment-category">
                        <h3 class="payment-category-title">Transfer Bank</h3>
                        
                        <div class="payment-options">
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="bri" required>
                                <div class="payment-option-content">
                                    <div class="payment-logo">
                                        <span class="bank-logo">🏦</span>
                                        <span class="bank-name">Bank BRI</span>
                                    </div>
                                    <span class="payment-check">✓</span>
                                </div>
                            </label>

                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="bni" required>
                                <div class="payment-option-content">
                                    <div class="payment-logo">
                                        <span class="bank-logo">🏦</span>
                                        <span class="bank-name">Bank BNI</span>
                                    </div>
                                    <span class="payment-check">✓</span>
                                </div>
                            </label>

                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="jago" required>
                                <div class="payment-option-content">
                                    <div class="payment-logo">
                                        <span class="bank-logo">🏦</span>
                                        <span class="bank-name">Bank Jago</span>
                                    </div>
                                    <span class="payment-check">✓</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- QRIS -->
                    <div class="payment-category">
                        <h3 class="payment-category-title">E-Wallet & QRIS</h3>
                        
                        <div class="payment-options">
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="qris" required>
                                <div class="payment-option-content">
                                    <div class="payment-logo">
                                        <span class="bank-logo">📱</span>
                                        <span class="bank-name">QRIS</span>
                                    </div>
                                    <span class="payment-check">✓</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Cash -->
                    <div class="payment-category">
                        <h3 class="payment-category-title">Pembayaran Tunai</h3>
                        
                        <div class="payment-options">
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="cash" required>
                                <div class="payment-option-content">
                                    <div class="payment-logo">
                                        <span class="bank-logo">💵</span>
                                        <span class="bank-name">Bayar di Tempat (COD)</span>
                                    </div>
                                    <span class="payment-check">✓</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" id="submitPayment">
                        Proses Pembayaran
                    </button>
                </form>
            </div>

            <!-- Summary Section -->
            <div class="section checkout-summary">
                <h2 class="section-title">Ringkasan Pesanan</h2>
                
                <div class="summary-section">
                    <h4 class="summary-subtitle">Data Pemesan</h4>
                    <div class="summary-info">
                        <p><strong>Nama:</strong> <?php echo htmlspecialchars($checkoutData['name']); ?></p>
                        <p><strong>No. HP:</strong> <?php echo htmlspecialchars($checkoutData['phone']); ?></p>
                        <p><strong>Alamat:</strong> <?php echo htmlspecialchars($checkoutData['address']); ?></p>
                    </div>
                </div>

                <div class="summary-section">
                    <h4 class="summary-subtitle">Produk</h4>
                    <?php foreach ($cartData['items'] as $item): ?>
                        <div class="summary-item">
                            <span class="summary-item-name"><?php echo htmlspecialchars($item['name']); ?></span>
                            <span class="summary-item-qty">x<?php echo $item['quantity']; ?></span>
                            <span class="summary-item-price">Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="cart-total">
                    <span class="cart-total-label">Total:</span>
                    <span class="cart-total-amount">Rp <?php echo number_format($cartData['total'], 0, ',', '.'); ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal" id="successModal">
        <div class="modal-content">
            <div class="modal-icon">✓</div>
            <h2 class="modal-title">Pesanan Berhasil!</h2>
            <p class="modal-message">Terima kasih telah berbelanja di SobatBanget.id</p>
            <div class="order-details" id="paymentDetails"></div>
            <button class="btn btn-primary" onclick="window.location.href='index.php'">
                Kembali ke Beranda
            </button>
        </div>
    </div>

    <script src="<?php echo BASEURL; ?>/bahan/payment.js"></script>
</body>
</html>
