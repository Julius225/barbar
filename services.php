<?php
require 'config.php';

$conn = getConnection();
$barbers = $conn->query("SELECT * FROM barbers")->fetch_all(MYSQLI_ASSOC);
$services = $conn->query("SELECT * FROM services")->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - Barber Shop</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <nav>
            <h1>💈 Barber Shop</h1>
            <div>
                <?php if (isLoggedIn()): ?>
                    <span>Hello, <?= htmlspecialchars($_SESSION['name']) ?> | </span>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a> | <a href="register.php">Register</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <main>
        <div class="container">
            <h2>Book Appointment</h2>
            <form id="bookingForm" method="POST" action="book.php">
                <div class="grid">
                    <div class="form-group">
                        <label>Service</label>
                        <select name="service_id" id="service_id" required onchange="updatePrice()">
                            <option value="">Select Service</option>
                            <?php foreach ($services as $service): ?>
                                <option value="<?= $service['service_id'] ?>" data-price="<?= $service['price'] ?>">
                                    <?= htmlspecialchars($service['service_name']) ?> - $<?= $service['price'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Barber</label>
                        <select name="barber_id" id="barber_id" required>
                            <option value="">Select Barber</option>
                            <?php foreach ($barbers as $barber): ?>
                                <option value="<?= $barber['barber_id'] ?>">
                                    <?= htmlspecialchars($barber['name']) ?> (<?= htmlspecialchars($barber['specialization']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" name="booking_date" id="booking_date" required min="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="form-group">
                        <label>Time</label>
                        <select name="booking_time" id="booking_time" required>
                            <option value="">Select Time</option>
                            <?php for ($h=9; $h<=18; $h++): ?>
                                <?php for ($m=0; $m<60; $m+=30): ?>
                                    <option value="<?= sprintf('%02d:%02d', $h, $m) ?>"><?= sprintf('%02d:%02d', $h, $m) ?></option>
                                <?php endfor; ?>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Total Price</label>
                        <input type="text" id="total_price" readonly value="$0.00">
                    </div>
                </div>
                <button type="submit" class="btn" style="width: 100%;">Book Appointment</button>
            </form>
        </div>
    </main>

    <script>
        function updatePrice() {
            const service = document.getElementById('service_id');
            const price = document.getElementById('total_price');
            if (service.value) {
                price.value = '$' + service.options[service.selectedIndex].dataset.price;
            } else {
                price.value = '$0.00';
            }
        }

        // Check availability on date/time change
        document.getElementById('booking_date').addEventListener('change', checkAvailability);
        document.getElementById('booking_time').addEventListener('change', checkAvailability);
        document.getElementById('barber_id').addEventListener('change', checkAvailability);

        function checkAvailability() {
            const formData = new FormData(document.getElementById('bookingForm'));
            fetch('check_availability.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (!data.available) {
                    alert('This slot is not available!');
                    document.querySelector('button[type="submit"]').disabled = true;
                } else {
                    document.querySelector('button[type="submit"]').disabled = false;
                }
            });
        }
    </script>
</body>
</html>

