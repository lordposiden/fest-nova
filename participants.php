<?php
session_start();
// Admin only access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}
require_once 'db_connect.php';

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch participants with successful payments using JOIN
$query = "SELECT 
            e.title AS event_name, 
            u.full_name AS participant_name, 
            u.email, 
            p.payment_status,
            p.payment_date
          FROM registrations r
          JOIN users u ON r.user_id = u.user_id
          JOIN events e ON r.event_id = e.event_id
          JOIN payments p ON r.registration_id = p.registration_id
          WHERE p.payment_status = 'success'
          ORDER BY e.title ASC, p.payment_date DESC";

$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Participants List | Fest Nova</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .header { margin-bottom: 40px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { font-size: 2.2rem; margin-bottom: 8px; }
        .header p { color: rgba(255, 255, 255, 0.5); }

        .table-container {
            background: var(--glass);
            backdrop-filter: blur(15px);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            animation: fadeInUp 0.8s ease-out;
            overflow-x: auto;
        }

        table { width: 100%; border-collapse: collapse; min-width: 700px; }
        th { text-align: left; padding: 18px; color: rgba(255, 255, 255, 0.5); font-weight: 400; border-bottom: 1px solid var(--border); text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px; }
        td { padding: 18px; border-bottom: 1px solid var(--border); color: var(--text); font-size: 0.95rem; }
        tr { transition: all 0.3s ease; }
        tr:hover { background: rgba(255, 255, 255, 0.03); }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            background: rgba(46, 213, 115, 0.1);
            color: #2ed573;
            border: 1px solid rgba(46, 213, 115, 0.2);
        }

        .event-tag { color: var(--accent); font-weight: 600; font-size: 0.9rem; }
        .user-email { color: rgba(255, 255, 255, 0.5); font-size: 0.85rem; }

        @keyframes fadeInDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        /* Scrollbar styles */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: var(--bg); }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--primary); }

        @media (max-width: 900px) {
            .sidebar { display: none; }
            .main-content { padding: 20px; }
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <main class="main-content">
        <div class="header">
            <h1>Official Participants</h1>
            <p>Verified registrations with successful payments.</p>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Participant</th>
                        <th>Registered Event</th>
                        <th>Email Address</th>
                        <th>Payment Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($row['participant_name']); ?></strong></td>
                                <td class="event-tag"><?php echo htmlspecialchars($row['event_name']); ?></td>
                                <td class="user-email"><?php echo htmlspecialchars($row['email']); ?></td>
                                <td>
                                    <span class="status-badge">
                                        <i class="fa-solid fa-circle-check"></i> 
                                        Paid
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 60px; color: rgba(255,255,255,0.3);">
                                <i class="fa-solid fa-user-slash" style="font-size: 3rem; margin-bottom: 15px; display: block;"></i>
                                No paid participants found yet.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
