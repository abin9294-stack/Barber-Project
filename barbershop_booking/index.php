<?php
require_once 'includes/app.php';
require_once 'config/db.php';
$branches = mysqli_query($conn, "SELECT * FROM branches ORDER BY id ASC");
$today = date('Y-m-d');
$title = 'Booking';
$active = 'booking';
require 'includes/header.php';
?>

    <main class="container">
        <form id="bookingForm" class="booking-card">
            <!-- 1. Pilih Cabang -->
            <section class="step">
                <h2>1. Pilih Cabang</h2>
                <select id="branch_id" name="branch_id" required>
                    <option value="">-- Pilih Lokasi Cabang --</option>
                    <?php while ($b = mysqli_fetch_assoc($branches)): ?>
                        <option value="<?= $b['id'] ?>">
                            <?= htmlspecialchars($b['name']) ?> - <?= htmlspecialchars($b['address']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </section>

            <!-- 2. Tanggal & Jam -->
            <section class="step grid-2">
                <div>
                    <h2>2. Pilih Tanggal</h2>
                    <input type="date" id="booking_date" name="booking_date" min="<?= $today ?>" value="<?= $today ?>" required>
                </div>
                <div>
                    <h2>3. Pilih Jam</h2>
                    <select id="booking_time" name="booking_time" required>
                        <?php foreach (TIME_SLOTS as $slot): ?>
                            <option value="<?= $slot ?>"><?= $slot ?> WIB</option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </section>

            <!-- 3. Pilih Barber -->
            <section class="step">
                <h2>4. Pilih Barber</h2>
                <div id="barberList" class="barber-grid">
                    <p class="hint">Silakan pilih cabang terlebih dahulu untuk melihat ketersediaan barber.</p>
                </div>
                <input type="hidden" id="barber_id" name="barber_id" required>
            </section>

            <!-- 4. Layanan & Data Pelanggan -->
            <section class="step">
                <h2>5. Layanan & Data Diri</h2>
                <select id="service_name" name="service_name" required>
                    <?php foreach (SERVICES as $name => $price): ?>
                        <option value="<?= e($name) ?>"><?= e(service_label($name)) ?></option>
                    <?php endforeach; ?>
                </select>

                <div class="grid-2 mt-12">
                    <input type="text" id="customer_name" name="customer_name" placeholder="Nama Lengkap" required>
                    <input type="tel" id="customer_phone" name="customer_phone" placeholder="Nomor WhatsApp (08xx)" required>
                </div>
            </section>

            <button type="submit" id="submitBtn" class="btn-submit">Lihat Ringkasan</button>
            <div id="messageBox" class="message-box"></div>
        </form>

        <!-- 5. Ringkasan & Konfirmasi (muncul setelah form lengkap) -->
        <section id="summaryCard" class="booking-card" hidden>
            <h2 class="page-title">Ringkasan Booking</h2>
            <p class="page-sub">Cek lagi datanya sebelum konfirmasi.</p>
            <dl class="detail">
                <dt>Cabang</dt><dd id="sumBranch"></dd>
                <dt>Tanggal</dt><dd id="sumDate"></dd>
                <dt>Jam</dt><dd id="sumTime"></dd>
                <dt>Barber</dt><dd id="sumBarber"></dd>
                <dt>Layanan</dt><dd id="sumService"></dd>
                <dt>Nama</dt><dd id="sumName"></dd>
                <dt>WhatsApp</dt><dd id="sumPhone"></dd>
                <dt class="total">Total Bayar</dt><dd class="total" id="sumPrice"></dd>
            </dl>
            <div id="summaryMessage" class="message-box"></div>
            <div class="actions">
                <button type="button" id="backBtn" class="btn-outline">Ubah Data</button>
                <button type="button" id="confirmBtn" class="btn-submit">Konfirmasi Booking</button>
            </div>
        </section>
    </main>

    <script src="assets/js/app.js"></script>
<?php require 'includes/footer.php'; ?>
