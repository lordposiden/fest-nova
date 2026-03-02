<?php
session_start();
// Admin only access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}
require_once 'db_connect.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $city = trim($_POST['city']);

    if (empty($name)) {
        $error = "College name is required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO colleges (name, city) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $city);
        if ($stmt->execute()) {
            $success = "College added successfully!";
        } else {
            $error = "Error: " . $conn->error;
        }
        $stmt->close();
    }
}

$colleges = $conn->query("SELECT * FROM colleges ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Colleges | Fest Nova</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }

        .card { background: var(--glass); backdrop-filter: blur(15px); border: 1px solid var(--border); border-radius: 20px; padding: 30px; }
        h2 { margin-bottom: 25px; }

        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; margin-bottom: 8px; color: rgba(255,255,255,0.7); }
        .input-group input { width: 100%; padding: 12px; background: rgba(255,255,255,0.03); border: 1px solid var(--border); border-radius: 10px; color: white; outline: none; }
        .input-group input:focus { border-color: var(--primary); }

        .btn { width: 100%; padding: 12px; background: var(--primary); color: white; border: none; border-radius: 10px; cursor: pointer; font-weight: 600; }

        .list-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .list-table th, .list-table td { text-align: left; padding: 12px; border-bottom: 1px solid var(--border); }
        .list-table th { color: rgba(255,255,255,0.5); font-weight: 400; font-size: 0.85rem; }

        .alert { padding: 15px; border-radius: 10px; margin-bottom: 20px; text-align: center; }
        .alert-success { background: rgba(46, 213, 115, 0.1); color: #2ed573; border: 1px solid rgba(46, 213, 115, 0.2); }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <main class="main-content">
        <h1>College Management</h1>
        <p style="color: rgba(255,255,255,0.5); margin-bottom: 40px;">Add and view participating institutes.</p>

        <div class="grid">
            <div class="card">
                <h2>Add New College</h2>
                <?php if ($success): ?> <div class="alert alert-success"><?php echo $success; ?></div> <?php endif; ?>
                <form action="" method="POST">
                    <div class="input-group">
                        <label>College Name</label>
                        <input type="text" name="name" required placeholder="e.g. Stanford University">
                    </div>
                    <div class="input-group">
                        <label>City</label>
                        <input type="text" name="city" placeholder="e.g. California">
                    </div>
                    <button type="submit" class="btn">Register College</button>
                </form>
            </div>

            <div class="card">
                <h2>Registered Colleges</h2>
                <table class="list-table">
                    <thead>
                        <tr>
                            <th>College Name</th>
                            <th>City</th>
                            <th>Points</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $colleges->fetch_assoc()): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['city']); ?></td>
                                <td><span style="color: var(--accent);"><?php echo $row['total_points']; ?></span></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
