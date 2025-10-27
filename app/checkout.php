<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: '. BASEURL . '/index.php');
    exit;
}

$cartData = json_decode($_POST['cartData'], true);

$checkoutData = [
    'name' => '',
    'phone' => '',
    'address' => '',
    'locationType' => '',
    'grade' => '',
    'className' => ''
];

if (isset($_POST['checkoutData'])) {
    $postedData = json_decode($_POST['checkoutData'], true);
    if ($postedData) {
        $checkoutData = array_merge($checkoutData, $postedData);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Checkout - Kento</title>
	<link href="<?php echo BASEURL; ?>/icon/icon.ico" rel="icon">
	<link href="<?php echo BASEURL; ?>/bahan/style.css" rel="stylesheet">
	<script>
		const BASEURL = '<?php echo BASEURL; ?>';
	</script>
	<script src="<?php echo BASEURL; ?>/bahan/checkout.js"></script>
</head>
<body>
	<div class="container">
		<header>
			<h1>Checkout</h1>
		</header>
		<div class="main-content checkout-layout">
			<div class="checkout-form">
				<h2 class="section-title">Data Pemesan</h2>
				<form id="orderForm">
					<div class="form-group">
						<label class="form-label" for="customerName">Nama Lengkap *</label>
						<input type="text" id="customerName" class="form-control" required placeholder="Masukkan nama lengkap">
					</div>
					<div class="form-group">
						<label class="form-label" for="customerPhone">Nomor WhatsApp *</label>
						<span class="phone-prefix">+62</span>
						<input type="tel" id="customerPhone" class="form-control with-prefix" required placeholder="8xxxxxxxxxx" patern="8[0-9] {8,11}">
						<small class="form-text">**Contoh: 81234567890 (tanpa angka 0 di depan)</small>
					</div>
					<div class="form-group">
						<label class="form-label">Pilih Lokasi Penerimaan</label>
						<div class="radio-group">
							<input type="radio" id="lokasiSekolah" name="lokasiPengiriman" value="sekolah" checked onchange="toggleDeliveryForm()">
							<label for="lokasiSekolah">Sekolah</label>

							<input type="radio" id="lokasiRumah" name="lokasiPengiriman" value="rumah" onchange="toggleDeliveryForm()">
							<label for="lokasiRumah">Rumah</label>
						</div>
						<!-- form sekolah -->
						 <div id="formSekolah" class="form-group">
							<label class="form-group" for="grade">Kelas *</label>
							<select id="grade" class="form-control" required>
								<option value="" disabled selected>Pilih Kelas</option>
								<option value="10">10</option>
								<option value="11">11</option>
								<option value="12">12</option>
							</select>
							<label class="form-label" for="className">Nama Kelas *</label>
							   <input type="text" id="className" class="form-control"  required placeholder="Contoh: IPA 1, IPS 2">
						 </div>

						<!-- form rumah -->
						<div id="formRumah" class="form-group" style="display: none;">
							<label class="form-label" for="customerAddress">Alamat Rumah*</label>
							<textarea id="customerAddress" class="form-control" required placeholder="Masukan Alamat lengkap untuk pengiriman"></textarea>
						</div>
					</div>
					<div class="form-group">
						<label class="form-label" for="customerNotes">Catatan Pesanan</label>
						<textarea id="customerNotes" class="form-control" placeholder="Catatan tambahan (opsional)"></textarea>
					</div>
				</form>
			</div>

			<div class="checkout-summary">
				<div class="section">
					<h2 class="section-title">Ringkasan Pesanan</h2>
					<?php
					if ($cartData) {
						foreach ($cartData['items'] as $item) {
							echo "<div class='cart-item'>";
							echo "<div class='cart-item-details'>";
							echo "<span class='item-name'>{$item['name']}</span>";
							echo "<div class='item-price-details'>";
							echo "<span>Rp " . number_format($item['price'], 0, ',', '.') . "</span>";
							echo "<span> x {$item['quantity']}</span>";
							echo "</div>";
							echo "</div>";
							echo "<div class='item-subtotal'>Rp " . number_format($item['price'] * $item['quantity'], 0, ',', '.') . "</div>";
							echo "</div>";
						}
						echo "<div class='cart-total'>";
						echo "<span class='cart-total-label'>Total:</span>";
						echo "<span class='cart-total-amount'>Rp " . number_format($cartData['total'], 0, ',', '.') . "</span>";
						echo "</div>";
						echo '<form id="bayarForm" method="POST" action="' . BASEURL . '/app/bayar.php">';
						echo '<input type="hidden" name="cartData" value="' . htmlspecialchars(json_encode($cartData), ENT_QUOTES) . '">';
						foreach ($checkoutData as $key => $value) {
    echo '<input type="hidden" name="' . htmlspecialchars($key) . '" value="">';
}
echo '<button type="submit" class="btn btn-primary" id="metodebayar" style="margin-top: 16px;">Pilih Metode Pembayaran</button>';
echo '</form>';
					} else {
						echo '<button class="btn btn-primary" id="metodebayar" style="margin-top: 16px;" disabled>Pilih Metode Pembayaran</button>';
					}
					?>
				</div>
			</div>
		</div>
	</div>
</body>
</html>
