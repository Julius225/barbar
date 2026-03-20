<?php
require '../config.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$conn = getConnection();

if ($_POST && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $name = trim($_POST['name']);
        $specialization = trim($_POST['specialization']);
        $stmt = $conn->prepare("INSERT INTO barbers (name, specialization) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $specialization);
        $stmt->execute();
    } elseif ($_POST['action'] == 'delete' && $_POST['barber_id']) {
        $stmt = $conn->prepare("DELETE FROM barbers WHERE barber_id = ?");
        $stmt->bind_param("i", $_POST['barber_id']);
        $stmt->execute();
    }
}

$barbers = $conn->query("SELECT * FROM barbers ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Barbers</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <header>
        <nav>
            <h1>💈 Manage Barbers</h1>
            <div><a href="dashboard.php">Dashboard</a></div>
        </nav>
    </header>

    <main>
        <div class="container">
            <h2>Barber Management</h2>
            
            <form method="POST" class="card" style="margin-bottom: 2rem;">
                <input type="hidden" name="action" value="add">
                <div class="grid">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>Specialization</label>
                        <input type="text" name="specialization" required>
                    </div>
                </div>
                <button type="submit" class="btn">Add Barber</button>
            </form>

            <h3>Current Barbers</h3>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Specialization</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($barbers as $barber): ?>
                            <tr>
                                <td><?= $barber['barber_id'] ?></td>
                                <td><?= htmlspecialchars($barber['name']) ?></td>
                                <td><?= htmlspecialchars($barber['specialization']) ?></td>
                                <td>
                                    <span style="color: <?= $barber['availability_status'] == 'available' ? '#28a745' : '#dc3545' ?>">
                                        <?= ucfirst($barber['availability_status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="barber_id" value="<?= $barber['barber_id'] ?>">
                                        <button type="submit" class="btn" style="padding: 0.5rem 1rem; font-size: 0.9rem;" 
                                                onclick="return confirm('Delete <?= htmlspecialchars($barber['name']) ?>?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>

