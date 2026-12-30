<?php
$host = 'localhost'; // Ganti jadi 'db' kalau pakai Docker Compose
$user = 'root';
$pass = 'dreamteam1';
$db   = 'barbershop_db';

try {
    $conn = mysqli_connect($host, $user, $pass, $db);
    mysqli_set_charset($conn, 'utf8mb4');
} catch (mysqli_sql_exception $ex) {
    die('Koneksi database gagal. Pastikan MySQL sudah jalan dan database.sql sudah di-import.');
}
?>
