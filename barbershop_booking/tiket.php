<?php
require_once 'includes/app.php';
require_once 'config/db.php';

$kode = (string)($_GET['kode'] ?? '');
// Tiket hanya bisa dibuka oleh yang booking / yang lolos Cek Booking
$booking = isset($_SESSION['tiket'][$kode]) ? cari_booking($conn, $kode) : null;

$title = 'E-Tiket';
$active = $booking ? 'booking' : 'cek';
require 'includes/header.php';
?>
    <main class="container">
        <div class="booking-card ticket">
        <?php if ($booking): ?>
            <h2 class="page-title">Booking Terkonfirmasi</h2>
            <p class="page-sub">Tunjukkan kode ini ke kasir saat datang.</p>
            <div class="ticket-code"><?= e($booking['booking_code']) ?></div>
            <dl class="detail">
                <dt>Cabang</dt><dd><?= e($booking['branch_name']) ?><br><small><?= e($booking['branch_address']) ?></small></dd>
                <dt>Tanggal</dt><dd><?= e(tanggal_indo($booking['booking_date'])) ?></dd>
                <dt>Jam</dt><dd><?= e($booking['booking_time']) ?> WIB</dd>
                <dt>Barber</dt><dd><?= e($booking['barber_name']) ?></dd>
                <dt>Layanan</dt><dd><?= e($booking['service_name']) ?></dd>
                <dt>Nama</dt><dd><?= e($booking['customer_name']) ?></dd>
                <dt>WhatsApp</dt><dd><?= e($booking['customer_phone']) ?></dd>
            </dl>
            <div class="actions no-print">
                <button type="button" class="btn-outline" onclick="window.print()">Cetak / Simpan PDF</button>
                <a href="index.php" class="btn-submit">Booking Lagi</a>
            </div>
        <?php else: ?>
            <h2 class="page-title">Tiket tidak ditemukan</h2>
            <p class="page-sub">Buka lewat menu Cek Booking dengan kode dan nomor WhatsApp kamu.</p>
            <a href="cek.php" class="btn-submit">Cek Booking</a>
        <?php endif; ?>
        </div>
    </main>
<?php require 'includes/footer.php'; ?>
