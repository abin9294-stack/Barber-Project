<?php
header('Content-Type: application/json');
require_once '../includes/app.php';
require_once '../config/db.php';

function gagal($pesan) {
    echo json_encode(['success' => false, 'message' => $pesan]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    gagal('Method tidak diizinkan');
}

$data = json_decode(file_get_contents('php://input'), true);

$branch_id = (int)($data['branch_id'] ?? 0);
$barber_id = (int)($data['barber_id'] ?? 0);
$name      = trim((string)($data['customer_name'] ?? ''));
$phone     = trim((string)($data['customer_phone'] ?? ''));
$date      = (string)($data['booking_date'] ?? '');
$time      = (string)($data['booking_time'] ?? '');
$service   = (string)($data['service_name'] ?? '');

// Validasi di server (jangan percaya data dari browser saja)
if (!$branch_id || !$barber_id || !$name || !$phone || !$date || !$time || !$service) gagal('Semua field wajib diisi.');
if (strlen($name) > 100) gagal('Nama terlalu panjang.');
if (!preg_match('/^08\d{8,12}$/', $phone)) gagal('Nomor WhatsApp tidak valid.');
$d = DateTime::createFromFormat('Y-m-d', $date);
if (!$d || $d->format('Y-m-d') !== $date) gagal('Tanggal tidak valid.');
if (!in_array($time, TIME_SLOTS, true)) gagal('Jam tidak valid.');
if (slot_sudah_lewat($date, $time)) gagal('Jam tersebut sudah lewat.');
if (!isset(SERVICES[$service])) gagal('Layanan tidak valid.');

$check = mysqli_query($conn, "SELECT id FROM barbers WHERE id = $barber_id AND branch_id = $branch_id");
if (mysqli_num_rows($check) === 0) gagal('Barber tidak terdaftar di cabang ini.');

// Cek apakah slot sudah diambil orang lain
$check = mysqli_query($conn, "
    SELECT id FROM bookings
    WHERE barber_id = $barber_id AND booking_date = '$date' AND booking_time = '$time'
");
if (mysqli_num_rows($check) > 0) gagal('Maaf, barber ini sudah dibooking di jam tersebut.');

$booking_code = 'CRN-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

$name_sql    = mysqli_real_escape_string($conn, $name);
$service_sql = mysqli_real_escape_string($conn, service_label($service));

try {
    $insert = mysqli_query($conn, "
        INSERT INTO bookings (booking_code, branch_id, barber_id, customer_name, customer_phone, booking_date, booking_time, service_name)
        VALUES ('$booking_code', $branch_id, $barber_id, '$name_sql', '$phone', '$date', '$time', '$service_sql')
    ");
} catch (mysqli_sql_exception $ex) {
    // 1062 = dobel (dua orang konfirmasi slot yang sama bersamaan)
    gagal($ex->getCode() === 1062 ? 'Maaf, slot ini baru saja diambil orang lain.' : 'Gagal menyimpan booking.');
}
if (!$insert) gagal('Gagal menyimpan booking.');

// Tandai tiket ini milik pengunjung sekarang
$_SESSION['tiket'][$booking_code] = true;

echo json_encode([
    'success' => true,
    'message' => 'Booking berhasil dikonfirmasi!',
    'booking_code' => $booking_code
]);
