<?php
require_once '../includes/app.php';
require_once '../config/db.php';
require_once '../config/admin.php';

$_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(16));
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        exit('Sesi tidak valid, silakan muat ulang halaman.');
    }
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'login') {
        if (($_POST['username'] ?? '') === $admin_user && password_verify((string)($_POST['password'] ?? ''), $admin_hash)) {
            session_regenerate_id(true);
            $_SESSION['admin'] = true;
            header('Location: index.php');
            exit;
        }
        $error = 'Username atau password salah.';
    } elseif ($aksi === 'logout') {
        unset($_SESSION['admin']);
        header('Location: index.php');
        exit;
    } elseif ($aksi === 'batal' && !empty($_SESSION['admin'])) {
        // Hapus booking -> slot barber jadi Available lagi
        $id = (int)($_POST['id'] ?? 0);
        mysqli_query($conn, "DELETE FROM bookings WHERE id = $id");
        header('Location: index.php?' . $_SERVER['QUERY_STRING']);
        exit;
    }
}

$title = 'Admin';
$active = 'admin';
$base = '../';
require '../includes/header.php';

if (empty($_SESSION['admin'])):
?>
    <main class="container narrow">
        <form method="post" class="booking-card">
            <h2 class="page-title">Login Admin</h2>
            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
            <input type="hidden" name="aksi" value="login">
            <div class="step"><input type="text" name="username" placeholder="Username" required></div>
            <div class="step"><input type="password" name="password" placeholder="Password" required></div>
            <button type="submit" class="btn-submit">Masuk</button>
            <?php if ($error): ?><div class="message-box error"><?= e($error) ?></div><?php endif; ?>
        </form>
    </main>
<?php
else:
    // Tanggal kosong = tampilkan semua booking
    $tanggal = (string)($_GET['tanggal'] ?? '');
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) $tanggal = '';
    $cabang = (int)($_GET['cabang'] ?? 0);

    $where = [];
    if ($tanggal) $where[] = "bk.booking_date = '$tanggal'";
    if ($cabang)  $where[] = "bk.branch_id = $cabang";
    $filter = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $res = mysqli_query($conn, "
        SELECT bk.*, br.name AS branch_name, b.name AS barber_name
        FROM bookings bk
        JOIN branches br ON br.id = bk.branch_id
        JOIN barbers b ON b.id = bk.barber_id
        $filter
        ORDER BY bk.booking_date DESC, bk.booking_time, br.id
    ");
    $rows = [];
    $total = 0;
    $perBarber = [];
    $perCabang = [];
    while ($row = mysqli_fetch_assoc($res)) {
        // service_name tersimpan sebagai "Nama Layanan - Rp 70.000"
        $row['layanan'] = $row['service_name'];
        $row['harga'] = 0;
        if (preg_match('/^(.*) - Rp ([\d.]+)$/', $row['service_name'], $m)) {
            $row['layanan'] = $m[1];
            $row['harga'] = (int) str_replace('.', '', $m[2]);
        }
        $rows[] = $row;
        $total += $row['harga'];

        $barber = $row['barber_name'] . ' (' . $row['branch_name'] . ')';
        $perBarber[$barber] ??= ['jumlah' => 0, 'total' => 0];
        $perBarber[$barber]['jumlah']++;
        $perBarber[$barber]['total'] += $row['harga'];

        $nama = $row['branch_name'];
        $perCabang[$nama] ??= ['jumlah' => 0, 'total' => 0];
        $perCabang[$nama]['jumlah']++;
        $perCabang[$nama]['total'] += $row['harga'];
    }
    $branches = mysqli_query($conn, "SELECT id, name FROM branches ORDER BY id");
?>
    <main class="container wide admin">
        <div class="booking-card">
            <div class="admin-head">
                <h2 class="page-title">Daftar Booking</h2>
                <form method="post">
                    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                    <button name="aksi" value="logout" class="btn-outline small">Keluar</button>
                </form>
            </div>

            <form method="get" class="grid-3 step">
                <input type="date" name="tanggal" value="<?= e($tanggal) ?>">
                <select name="cabang">
                    <option value="0">Semua Cabang</option>
                    <?php while ($b = mysqli_fetch_assoc($branches)): ?>
                        <option value="<?= $b['id'] ?>" <?= $cabang === (int)$b['id'] ? 'selected' : '' ?>><?= e($b['name']) ?></option>
                    <?php endwhile; ?>
                </select>
                <button type="submit" class="btn-submit">Tampilkan</button>
            </form>
            <p class="page-sub">Kosongkan tanggal untuk melihat semua booking. <a href="index.php" class="reset">Reset filter</a></p>

            <div class="grid-2 step">
                <div class="stat"><span>Total Booking</span><strong><?= count($rows) ?></strong></div>
                <div class="stat"><span>Estimasi Pendapatan</span><strong><?= e(rupiah($total)) ?></strong></div>
            </div>

            <?php if (!$rows): ?>
                <p class="hint">Belum ada booking.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <tr><th>Tanggal / Jam</th><th>Kode</th><th>Pelanggan</th><th>Cabang</th><th>Barber</th><th>Layanan</th><th>Harga</th><th></th></tr>
                        <?php foreach ($rows as $r): ?>
                            <tr>
                                <td><?= e(date('d/m/Y', strtotime($r['booking_date']))) ?><br><small><?= e($r['booking_time']) ?> WIB</small></td>
                                <td><?= e($r['booking_code']) ?></td>
                                <td><?= e($r['customer_name']) ?><br><small><?= e($r['customer_phone']) ?></small></td>
                                <td><?= e($r['branch_name']) ?></td>
                                <td><?= e($r['barber_name']) ?></td>
                                <td><?= e($r['layanan']) ?></td>
                                <td class="harga"><?= e(rupiah($r['harga'])) ?></td>
                                <td>
                                    <form method="post" onsubmit="return confirm('Batalkan booking ini?')">
                                        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                                        <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                        <button name="aksi" value="batal" class="btn-danger">Batalkan</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>

                <div class="grid-2 rekap">
                    <?php foreach (['Rekap per Barber' => $perBarber, 'Rekap per Cabang' => $perCabang] as $judul => $data): ?>
                        <div>
                            <h2 class="page-title"><?= e($judul) ?></h2>
                            <?php foreach ($data as $nama => $d): ?>
                                <div class="price-row"><span><?= e($nama) ?> &middot; <?= $d['jumlah'] ?>x</span><strong><?= e(rupiah($d['total'])) ?></strong></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
<?php
endif;
require '../includes/footer.php';
