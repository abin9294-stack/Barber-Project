<?php
// Variabel: $title, $active, $base ('' atau '../')
$base = $base ?? '';
$menu = [
    'booking' => ['index.php', 'Booking'],
    'layanan' => ['layanan.php', 'Layanan & Cabang'],
    'cek'     => ['cek.php', 'Cek Booking'],
    'admin'   => ['admin/index.php', 'Admin'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crown Barbershop - <?= e($title) ?></title>
    <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="brand">CROWN <span>BARBERSHOP</span></div>
        <p class="tagline">Premium Grooming & Haircut Booking</p>
        <nav class="menu">
            <?php foreach ($menu as $key => [$url, $label]): ?>
                <a href="<?= $base . $url ?>" class="<?= ($active ?? '') === $key ? 'active' : '' ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
    </header>
