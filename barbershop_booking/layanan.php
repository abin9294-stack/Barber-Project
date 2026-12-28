<?php
require_once 'includes/app.php';
require_once 'config/db.php';

$branches = mysqli_query($conn, "SELECT * FROM branches ORDER BY id ASC");
$barbers = [];
$res = mysqli_query($conn, "SELECT * FROM barbers ORDER BY id ASC");
while ($row = mysqli_fetch_assoc($res)) {
    $barbers[$row['branch_id']][] = $row;
}

$title = 'Layanan & Cabang';
$active = 'layanan';
require 'includes/header.php';
?>
    <main class="container">
        <section class="booking-card step">
            <h2 class="page-title">Daftar Layanan</h2>
            <?php foreach (SERVICES as $name => $price): ?>
                <div class="price-row"><span><?= e($name) ?></span><strong><?= e(rupiah($price)) ?></strong></div>
            <?php endforeach; ?>
        </section>

        <?php while ($b = mysqli_fetch_assoc($branches)): ?>
            <section class="booking-card step">
                <h2 class="page-title"><?= e($b['name']) ?></h2>
                <p class="page-sub"><?= e($b['address']) ?> &middot; Slot booking <?= TIME_SLOTS[0] ?>–<?= TIME_SLOTS[count(TIME_SLOTS) - 1] ?> WIB</p>
                <div class="barber-grid">
                    <?php foreach ($barbers[$b['id']] ?? [] as $barber): ?>
                        <div class="barber-card static">
                            <div>
                                <div class="barber-name"><?= e($barber['name']) ?></div>
                                <div class="barber-spec"><?= e($barber['specialty']) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endwhile; ?>

        <a href="index.php" class="btn-submit">Booking Sekarang</a>
    </main>
<?php require 'includes/footer.php'; ?>
