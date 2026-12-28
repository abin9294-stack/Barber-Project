<?php
// Data & fungsi yang dipakai bersama semua halaman
date_default_timezone_set('Asia/Jakarta');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Daftar layanan + harga (ubah harga cukup di sini)
const SERVICES = [
    'Gentleman Haircut'     => 70000,
    'Haircut & Hair Wash'   => 85000,
    'Haircut & Beard Trim'  => 100000,
    'Full Grooming Package' => 130000,
];

const TIME_SLOTS = ['10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00', '19:00', '20:00'];

function e($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

function rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function service_label($name) {
    return $name . ' - ' . rupiah(SERVICES[$name]);
}

function tanggal_indo($date) {
    $hari  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = strtotime($date);
    return $hari[date('w', $t)] . ', ' . date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t);
}

// Jam yang sudah lewat tidak bisa dibooking
function slot_sudah_lewat($date, $time) {
    return strtotime("$date $time") <= time();
}

// Ambil data booking lengkap berdasarkan kode
function cari_booking($conn, $kode) {
    $kode = mysqli_real_escape_string($conn, $kode);
    $res  = mysqli_query($conn, "
        SELECT bk.*, br.name AS branch_name, br.address AS branch_address, b.name AS barber_name
        FROM bookings bk
        JOIN branches br ON br.id = bk.branch_id
        JOIN barbers b ON b.id = bk.barber_id
        WHERE bk.booking_code = '$kode'
    ");
    return mysqli_fetch_assoc($res);
}
