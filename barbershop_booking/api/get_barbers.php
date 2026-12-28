<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$branch_id = isset($_GET['branch_id']) ? (int)$_GET['branch_id'] : 0;
$date      = isset($_GET['date']) ? mysqli_real_escape_string($conn, $_GET['date']) : '';
$time      = isset($_GET['time']) ? mysqli_real_escape_string($conn, $_GET['time']) : '';

if (!$branch_id || !$date || !$time) {
    echo json_encode([]);
    exit;
}

$sql = "
    SELECT 
        b.id,
        b.name,
        b.specialty,
        CASE 
            WHEN bk.id IS NOT NULL THEN 'unavailable'
            ELSE 'available'
        END AS status
    FROM barbers b
    LEFT JOIN bookings bk 
        ON b.id = bk.barber_id 
        AND bk.booking_date = '$date' 
        AND bk.booking_time = '$time'
    WHERE b.branch_id = $branch_id
    ORDER BY b.id ASC
";

$result = mysqli_query($conn, $sql);
$barbers = [];

while ($row = mysqli_fetch_assoc($result)) {
    $barbers[] = $row;
}

echo json_encode($barbers);
?>
