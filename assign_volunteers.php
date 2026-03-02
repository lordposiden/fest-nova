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

// Handle Volunteer Assignment
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['user_id'];
    $event_id = $_POST['event_id'];
    $task = trim($_POST['task']);

    if (empty($user_id) || empty($event_id)) {
        $error = "User and Event selection is required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO volunteers (user_id, event_id, task) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $user_id, $event_id, $task);
        if ($stmt->execute()) {
            $success = "Volunteer assigned successfully!";
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}

// Fetch volunteers (verified users)
$vol_users = $conn->query("SELECT user_id, full_name, email FROM users WHERE role = 'volunteer' ORDER BY full_name ASC");
$events = $conn->query("SELECT event_id, title FROM events ORDER BY title ASC");

// Fetch active assignments
$assignments = $conn->query("SELECT v.assignment_id, v.task, u.full_name, e.title AS event_name 
                            FROM volunteers v 
                            JOIN users u ON v.user_id = u.user_id 
                            JOIN events e ON v.event_id = e.event_id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Volunteers | Fest Nova</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .grid { display: grid; grid-template-columns: 1fr; gap: 30px; }
        .card { background: var(--glass); backdrop-filter: blur(15px); border: 1px solid var(--border); border-radius: 20px; padding: 30px; margin-bottom: 30px; }
        h2 { margin-bottom: 25px; }
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; margin-bottom: 8px; color: rgba(255,255,255,0.7); }
        .input-group select, .input-group input { width: 100%; padding: 12px; background: rgba(255,255,255,0.03); border: 1px solid var(--border); border-radius: 10px; color: white; outline: none; }
        .btn { width: 100%; padding: 12px; background: var(--primary); color: white; border: none; border-radius: 10px; cursor: pointer; font-weight: 600; }
        .list-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .list-table th, .list-table td { text-align: left; padding: 12px; border-bottom: 1px solid var(--border); }
        .list-table th { color: rgba(255,255,255,0.5); font-weight: 400; font-size: 0.85rem; }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <main class="main-content">
        <h1>Volunteer Management</h1>
        <p style="color: rgba(255,255,255,0.5); margin-bottom: 40px;">Assign verified volunteers to specific events.</p>

        <div class="card">
            <h2>New Duty Assignment</h2>
            <?php if ($success): ?> <div class="alert alert-success"><?php echo $success; ?></div> <?php endif; ?>
            <form action="" method="POST" style="display: grid; grid-template-columns: 1fr 1fr 1fr 150px; gap: 20px; align-items: flex-end;">
                <div class="input-group">
                    <label>Select Volunteer</label>
                    <select name="user_id" required>
                        <option value="" disabled selected>Select User...</option>
                        <?php while($row = $vol_users->fetch_assoc()): ?>
                            <option value="<?php echo $row['user_id']; ?>"><?php echo htmlspecialchars($row['full_name']); ?> (<?php echo htmlspecialchars($row['email']); ?>)</option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="input-group">
                    <label>Event</label>
                    <select name="event_id" required>
                        <option value="" disabled selected>Select Event...</option>
                        <?php while($row = $events->fetch_assoc()): ?>
                            <option value="<?php echo $row['event_id']; ?>"><?php echo htmlspecialchars($row['title']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="input-group">
                    <label>Assigned Task</label>
                    <input type="text" name="task" placeholder="e.g. Stage Management">
                </div>
                <button type="submit" class="btn">Assign</button>
            </form>
        </div>

        <div class="card">
            <h2>Current Assignments</h2>
            <table class="list-table">
                <thead>
                    <tr>
                        <th>Volunteer</th>
                        <th>Event</th>
                        <th>Duty/Task</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($assignments->num_rows > 0): ?>
                        <?php while($row = $assignments->fetch_assoc()): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($row['full_name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['event_name']); ?></td>
                                <td><span style="color: var(--secondary);"><?php echo htmlspecialchars($row['task']); ?></span></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="3" style="text-align: center; color: rgba(255,255,255,0.3);">No active assignments found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
