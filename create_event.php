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
    $title = trim($_POST['title']);
    $event_date = $_POST['event_date'];
    $description = trim($_POST['description']);
    $reg_fee = $_POST['reg_fee'];
    $category = $_POST['category'];

    if (empty($title) || empty($event_date) || empty($description)) {
        $error = "Please fill in all basic event details.";
    } else {
        $stmt = $conn->prepare("INSERT INTO events (title, event_date, description, reg_fee, category) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssds", $title, $event_date, $description, $reg_fee, $category);
        
        if ($stmt->execute()) {
            $success = "Event successfully created!";
        } else {
            $error = "Error creating event: " . $conn->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Event | Fest Nova</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .main-content { flex-grow: 1; padding: 40px; display: flex; justify-content: center; align-items: flex-start; }

        .form-container {
            background: var(--glass);
            backdrop-filter: blur(15px);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 40px;
            width: 100%;
            max-width: 650px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            animation: slideInUp 0.6s ease-out;
        }

        h2 { font-size: 2rem; margin-bottom: 30px; text-align: center; }

        .input-group { margin-bottom: 25px; }
        .input-group label { display: block; margin-bottom: 8px; color: rgba(255, 255, 255, 0.7); font-size: 0.9rem; }
        .input-group input, .input-group textarea, .input-group select {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border);
            border-radius: 12px;
            color: white;
            outline: none;
            transition: all 0.3s ease;
        }

        .input-group input:focus, .input-group textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 10px rgba(110, 69, 226, 0.2);
            background: rgba(255, 255, 255, 0.05);
        }

        .btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), #a277ff);
            color: white;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn:hover { transform: translateY(-3px); box-shadow: 0 15px 25px rgba(110, 69, 226, 0.3); }

        .alert { border-radius: 12px; padding: 15px; margin-bottom: 20px; text-align: center; font-size: 0.9rem; }
        .alert-success { background: rgba(46, 213, 115, 0.1); color: #2ed573; border: 1px solid rgba(46, 213, 115, 0.2); }
        .alert-error { background: rgba(255, 71, 87, 0.1); color: #ff4757; border: 1px solid rgba(255, 71, 87, 0.2); }

        @keyframes slideInUp { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <main class="main-content">
        <div class="form-container">
            <h2>Add New Event</h2>
            
            <?php if ($success): ?> <div class="alert alert-success"><?php echo $success; ?></div> <?php endif; ?>
            <?php if ($error): ?> <div class="alert alert-error"><?php echo $error; ?></div> <?php endif; ?>

            <form action="" method="POST">
                <div class="input-group">
                    <label>Event Title</label>
                    <input type="text" name="title" required placeholder="e.g. Hackathon 2024">
                </div>

                <div style="display: flex; gap: 20px;">
                    <div class="input-group" style="flex: 1;">
                        <label>Category</label>
                        <select name="category">
                            <option value="Technical">Technical</option>
                            <option value="Cultural">Cultural</option>
                            <option value="Sports">Sports</option>
                        </select>
                    </div>
                    <div class="input-group" style="flex: 1;">
                        <label>Event Date</label>
                        <input type="date" name="event_date" required>
                    </div>
                </div>

                <div class="input-group">
                    <label>Registration Fee (₹)</label>
                    <input type="number" step="0.01" name="reg_fee" required value="0.00">
                </div>

                <div class="input-group">
                    <label>Description</label>
                    <textarea name="description" rows="4" required placeholder="Describe the event rules and highlights..."></textarea>
                </div>

                <button type="submit" class="btn">Launch Event</button>
            </form>
        </div>
    </main>
</body>
</html>
