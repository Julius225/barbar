<?php
require 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$success = '';
$error = '';

if ($_POST) {
    $service_id = (int)$_POST['service_id'];
    $barber_id = (int)$_POST['barber_id'];
    $booking_date = $_POST['booking_date'];
    $booking_time = $_POST['booking_time'];
    $user_id = $_SESSION['user_id'];
    
    $conn = getConnection();
    
    // Check availability again
    $stmt = $conn->prepare("SELECT COUNT(*) FROM bookings WHERE barber_id = ? AND booking_date = ? AND booking_time = ? AND status != 'cancelled'");
    $stmt->bind_param("iss", $barber_id, $booking_date, $booking_time);
    $stmt->execute();
    if ($stmt->get_result()->fetch_row()[0] > 0) {
        $error = 'Slot not available';
    } else {
        // Get service price
        $stmt = $conn->prepare("SELECT price FROM services WHERE service_id = ?");
        $stmt->bind_param("i", $service_id);
        $stmt->execute();
        $price = $stmt->get_result()->fetch_assoc()['price'];
        
        // Create booking
        $stmt = $conn->prepare("INSERT INTO bookings (user_id, barber_id, service_id, booking_date, booking_time) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisss", $user_id, $barber_id, $service_id, $booking_date, $booking_time);
        if ($stmt->execute()) {
            $booking_id = $conn->insert_id;
            
            // Create payment record (simulated)
            $transaction_id = 'TXN' . time();
            $stmt = $conn->prepare("INSERT INTO payments (booking_id, amount, payment_status, transaction_id) VALUES (?, ?, 'paid', ?)");
            $stmt->bind_param("ids", $booking_id, $price, $transaction_id);
            $stmt->execute();
            $payment_id = $conn->insert_id;
            
            // Create receipt
            $stmt = $conn->prepare("INSERT INTO receipts (payment_id) VALUES (?)");
            $stmt->bind_param("i", $payment_id);
            $stmt->execute();
            
            $success = "Booking successful! Transaction ID: $transaction_id";
            
            // Update barber availability
            $stmt = $conn->prepare("UPDATE barbers SET availability_status = 'busy' WHERE barber_id = ?");
            $stmt->bind_param("i", $barber_id);
            $stmt->execute();
        } else {
            $error = 'Booking failed';
        }
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <nav>
            <h1>💈 Barber Shop</h1>
            <div><a href="dashboard.php">Dashboard</a> | <a href="services.php">New Booking</a></div>
        </nav>
    </header>

    <main>
        <div class="container" style="max-width: 500px; margin: 100px auto; text-align: center;">
            <?php if ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
                <div class="card">
                    <h3>Receipt</h3>
                    <p><strong>Print or save this for your records</strong></p>
                    <a href="receipt.php?booking_id=<?= $booking_id ?? '' ?>" class="btn">View Receipt</a>
                </div>
            <?php else: ?>
                <div class="alert alert-error"><?= $error ?></div>
                <a href="services.php" class="btn">Try Again</a>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>

