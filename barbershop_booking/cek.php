<?php
require_once 'includes/app.php';
require_once 'config/db.php';

$error = '';
$kode  = strtoupper(trim((string)($_POST['kode'] ?? '')));
$phone = trim((string)($_POST['phone'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking = cari_booking($conn, $kode);
    if ($booking && $booking['customer_phone'] === $phone) {
        $_SESSION['tiket'][$booking['booking_code']] = true;
        header('Location: tiket.php?kode=' . urlencode($booking['booking_code']));
        exit;
    }
    $error = 'Booking tidak ditemukan. Cek lagi kode dan nomor WhatsApp kamu.';
}

$title = 'Cek Booking';
$active = 'cek';
require 'includes/header.php';
?>
    <main class="container">
        <form method="post" class="booking-card">
            <h2 class="page-title">Cek Booking</h2>
            <p class="page-sub">Masukkan kode booking dan nomor WhatsApp yang dipakai saat booking.</p>
            <div class="grid-2 step">
                <input type="text" name="kode" placeholder="Kode Booking (CRN-...)" value="<?= e($kode) ?>" required>
                <input type="tel" name="phone" placeholder="Nomor WhatsApp (08xx)" value="<?= e($phone) ?>" required>
            </div>
            <button type="submit" class="btn-submit">Cari Booking</button>
            <?php if ($error): ?><div class="message-box error"><?= e($error) ?></div><?php endif; ?>
        </form>
    </main>
<?php require 'includes/footer.php'; ?>
