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

// Fetch events and colleges for dropdowns
$events = $conn->query("SELECT event_id, title FROM events ORDER BY title ASC");
$colleges = $conn->query("SELECT college_id, name FROM colleges ORDER BY name ASC");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $event_id = $_POST['event_id'];
    $college_id = $_POST['college_id'];
    $position = $_POST['position'];
    
    // Map points
    $points = 0;
    if ($position == 1) $points = 10;
    elseif ($position == 2) $points = 5;
    elseif ($position == 3) $points = 3;

    if (empty($event_id) || empty($college_id) || empty($position)) {
        $error = "Please fill in all selection fields.";
    } else {
        // Begin Transaction
        $conn->begin_transaction();
        try {
            // Insert into results
            $stmt1 = $conn->prepare("INSERT INTO results (event_id, college_id, position, points_awarded) VALUES (?, ?, ?, ?)");
            $stmt1->bind_param("iiii", $event_id, $college_id, $position, $points);
            $stmt1->execute();

            // Update College Total Points
            $stmt2 = $conn->prepare("UPDATE colleges SET total_points = total_points + ? WHERE college_id = ?");
            $stmt2->bind_param("ii", $points, $college_id);
            $stmt2->execute();

            $conn->commit();
            $success = "Result declared successfully! College awarded $points points.";
        } catch (Exception $e) {
            $conn->rollback();
            $error = "Transaction failed: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Declare Result | Fest Nova</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .main-content { flex-grow: 1; padding: 40px; display: flex; justify-content: center; align-items: center; }

        .form-card {
            background: var(--glass);
            backdrop-filter: blur(15px);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 40px;
            width: 100%;
            max-width: 550px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            animation: slideUp 0.6s ease-out;
        }

        h2 { font-size: 2rem; margin-bottom: 30px; text-align: center; }

        .input-group { margin-bottom: 25px; }
        .input-group label { display: block; margin-bottom: 8px; color: rgba(255, 255, 255, 0.7); font-size: 0.9rem; }
        .input-group select {
            width: 100%;
            padding: 14px 16px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border);
            border-radius: 12px;
            color: white;
            outline: none;
            transition: all 0.3s ease;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='white' viewBox='0 0 24 24'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 20px;
        }

        .input-group select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(110, 69, 226, 0.1);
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

        .btn:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(110, 69, 226, 0.3); }

        .alert { padding: 15px; border-radius: 12px; margin-bottom: 25px; text-align: center; font-size: 0.9rem; }
        .alert-success { background: rgba(46, 213, 115, 0.1); color: #2ed573; border: 1px solid rgba(46, 213, 115, 0.2); }
        .alert-error { background: rgba(255, 71, 87, 0.1); color: #ff4757; border: 1px solid rgba(255, 71, 87, 0.2); }

        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }

        select option { background: #0a0a12; color: white; }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <main class="main-content">
        <div class="form-card">
            <h2>Declare Result</h2>
            
            <?php if ($success): ?> <div class="alert alert-success"><?php echo $success; ?></div> <?php endif; ?>
            <?php if ($error): ?> <div class="alert alert-error"><?php echo $error; ?></div> <?php endif; ?>

            <form action="" method="POST">
                <div class="input-group">
                    <label>Select Event</label>
                    <select name="event_id" required>
                        <option value="" disabled selected>Choose the event...</option>
                        <?php while($row = $events->fetch_assoc()): ?>
                            <option value="<?php echo $row['event_id']; ?>"><?php echo htmlspecialchars($row['title']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="input-group">
                    <label>Participating College</label>
                    <select name="college_id" required>
                        <option value="" disabled selected>Choose the college...</option>
                        <?php while($row = $colleges->fetch_assoc()): ?>
                            <option value="<?php echo $row['college_id']; ?>"><?php echo htmlspecialchars($row['name']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="input-group">
                    <label>Position / Award</label>
                    <select name="position" required>
                        <option value="" disabled selected>Choose Position...</option>
                        <option value="1">1st Place (Winner) - 10 PT</option>
                        <option value="2">2nd Place (Runner up) - 5 PT</option>
                        <option value="3">3rd Place (Second Runner up) - 3 PT</option>
                    </select>
                </div>

                <button type="submit" class="btn">Confirm Result</button>
            </form>
        </div>
    </main>
</body>
</html>
