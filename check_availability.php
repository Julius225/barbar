<?php
require 'config.php';

header('Content-Type: application/json');

if ($_POST['barber_id'] && $_POST['booking_date'] && $_POST['booking_time']) {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT COUNT(*) FROM bookings WHERE barber_id = ? AND booking_date = ? AND booking_time = ? AND status != 'cancelled'");
    $stmt->bind_param("iss", $_POST['barber_id'], $_POST['booking_date'], $_POST['booking_time']);
    $stmt->execute();
    $count = $stmt->get_result()->fetch_row()[0];
    $conn->close();
    
    echo json_encode(['available' => $count == 0]);
} else {
    echo json_encode(['available' => false]);
}
?>

