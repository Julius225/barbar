<?php
require 'config.php';

// Check if user is logged in to show personalized nav
$nav_links = '';
if (isLoggedIn()) {
    $name = $_SESSION['name'] ?? 'User';
    $nav_links = "<span>Hello, " . htmlspecialchars($name) . ' | </span><a href="dashboard.php">Dashboard</a> | <a href="services.php">Book</a> | <a href="logout.php">Logout</a>';
} else {
    $nav_links = '<a href="login.php">Login</a> | <a href="register.php">Register</a>';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barber Shop Management System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <nav>
            <h1>💈 Barber Shop</h1>
            <div id="nav-links"><?= $nav_links ?></div>
        </nav>
    </header>

    <main>
        <section class="hero">
            <h2>Welcome to Our Barber Shop</h2>
            <p>Book your appointment today!</p>
            <a href="services.php" class="btn">Book Now</a>
        </section>
    </main>
</body>
</html>

