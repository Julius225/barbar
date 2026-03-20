<?php
require 'config.php';

if (!isLoggedIn() || !isset($_GET['booking_id'])) {
    header('Location: dashboard.php');
    exit;
}

$booking_id = (int)$_GET['booking_id'];
$user_id = $_SESSION['user_id'];

$conn = getConnection();
$stmt = $conn->prepare("
    SELECT b.*, s.service_name, s.price, br.name as barber_name, u.name as user_name,
           p.transaction_id, p.payment_date, r.receipt_id
    FROM bookings b 
    JOIN services s ON b.service_id = s.service_id 
    JOIN barbers br ON b.barber_id = br.barber_id
    JOIN users u ON b.user_id = u.user_id
    JOIN payments p ON b.booking_id = p.booking_id
    JOIN receipts r ON p.payment_id = r.payment_id
    WHERE b.booking_id = ? AND b.user_id = ?
");
$stmt->bind_param("ii", $booking_id, $user_id);
$stmt->execute();
$receipt = $stmt->get_result()->fetch_assoc();

if (!$receipt) {
    header('Location: dashboard.php');
    exit;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt #<?= $receipt['receipt_id'] ?></title>
    <link rel="stylesheet" href="styles.css">
    <style>
        @media print {
            header, nav { display: none; }
            body { margin: 0; }
            .receipt-container { max-width: 100%; }
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <h1>💈 Barber Shop</h1>
            <div><a href="dashboard.php">Dashboard</a></div>
        </nav>
    </header>

    <main>
        <div class="container receipt-container" style="max-width: 600px; margin: 100px auto;">
            <div style="text-align: center; border-bottom: 3px solid #333; padding-bottom: 1rem; margin-bottom: 2rem;">
                <h1 style="color: #333; margin: 0;">RECEIPT</h1>
                <h2 style="color: #666; margin: 0;">Receipt #<?= $receipt['receipt_id'] ?></h2>
            </div>
            
            <div class="grid" style="gap: 1rem;">
                <div class="card">
                    <h3>Customer Details</h3>
                    <p><strong>Name:</strong> <?= htmlspecialchars($receipt['user_name']) ?></p>
                </div>
                <div class="card">
                    <h3>Appointment Details</h3>
                    <p><strong>Date:</strong> <?= date('F j, Y', strtotime($receipt['booking_date'])) ?></p>
                    <p><strong>Time:</strong> <?= $receipt['booking_time'] ?></p>
                    <p><strong>Service:</strong> <?= htmlspecialchars($receipt['service_name']) ?></p>
                    <p><strong>Barber:</strong> <?= htmlspecialchars($receipt['barber_name']) ?></p>
                </div>
                <div class="card">
                    <h3>Payment Details</h3>
                    <p><strong>Amount:</strong> $<?= number_format($receipt['price'], 2) ?></p>
                    <p><strong>Transaction ID:</strong> <?= $receipt['transaction_id'] ?></p>
                    <p><strong>Date:</strong> <?= date('M j, Y g:i A', strtotime($receipt['payment_date'])) ?></p>
                    <p><strong>Status:</strong> <span style="color: green; font-weight: bold;">PAID</span></p>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 2rem;">
                <button onclick="window.print()" class="btn" style="width: 200px;">Print Receipt</button>
                <p style="margin-top: 1rem; font-size: 0.9rem; color: #666;">
                    Thank you for choosing Barber Shop! 💈
                </p>
            </div>
        </div>
    </main>
</body>
</html>

