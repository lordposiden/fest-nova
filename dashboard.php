<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once 'db_connect.php';

// Simple stats for dashboard
$event_count = $conn->query("SELECT COUNT(*) as total FROM events")->fetch_assoc()['total'];
$reg_count = $conn->query("SELECT COUNT(*) as total FROM registrations")->fetch_assoc()['total'];
$coll_count = $conn->query("SELECT COUNT(*) as total FROM colleges")->fetch_assoc()['total'];
$user_name = $_SESSION['full_name'];
$user_role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Fest Nova</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Main Content */
        .main-content {
            flex-grow: 1;
            padding: 40px;
            max-width: calc(100vw - var(--sidebar-width));
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            animation: fadeInDown 0.8s ease-out;
        }

        .user-info h1 { font-size: 2rem; }
        .user-info p { color: rgba(255, 255, 255, 0.5); font-size: 1rem; }

        .role-badge {
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            text-transform: uppercase;
            font-weight: 600;
            background: var(--primary);
            border: 1px solid var(--border);
        }

        .grid-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: var(--glass);
            border: 1px solid var(--border);
            padding: 30px;
            border-radius: 24px;
            transition: transform 0.3s ease, border-color 0.3s ease;
            animation: zoomIn 0.6s ease-out backwards;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
        }

        .stat-card i {
            position: absolute;
            right: 20px;
            top: 20px;
            font-size: 3rem;
            opacity: 0.1;
            color: var(--primary);
        }

        .stat-card h3 { font-size: 1.1rem; color: rgba(255, 255, 255, 0.6); margin-bottom: 10px; }
        .stat-card .value { font-size: 2.5rem; font-weight: 600; }

        @keyframes fadeInDown { from { opacity: 0; transform: translateY(-30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes zoomIn { from { opacity: 0; transform: scale(0.9); } to { opacity: 1; transform: scale(1); } }

        @media (max-width: 992px) {
            .sidebar { width: 80px; padding: 30px 10px; }
            .logo, .nav-link span, .user-info p { display: none; }
            .nav-link { justify-content: center; padding: 15px; }
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <main class="main-content">
        <div class="header">
            <div class="user-info">
                <h1>Hello, <?php echo htmlspecialchars(explode(' ', $user_name)[0]); ?>!</h1>
                <p>Welcome to your Fest Nova Command Center.</p>
            </div>
            <div class="role-badge"><?php echo $user_role; ?></div>
        </div>

        <div class="grid-stats">
            <div class="stat-card" style="animation-delay: 0.1s;">
                <i class="fa-solid fa-calendar-check"></i>
                <h3>Total Events</h3>
                <div class="value"><?php echo $event_count; ?></div>
            </div>
            <div class="stat-card" style="animation-delay: 0.2s;">
                <i class="fa-solid fa-id-card"></i>
                <h3>Total Registrations</h3>
                <div class="value"><?php echo $reg_count; ?></div>
            </div>
            <div class="stat-card" style="animation-delay: 0.3s;">
                <i class="fa-solid fa-award"></i>
                <h3>Colleges Participating</h3>
                <div class="value"><?php echo $coll_count; ?></div>
            </div>
        </div>

        <?php if ($user_role === 'admin'): ?>
        <div style="margin-top: 20px; animation: slideUp 0.6s ease-out backwards; animation-delay: 0.4s;">
            <h2 style="margin-bottom: 20px; font-size: 1.5rem;">Admin Quick Actions</h2>
            <div class="grid-stats">
                <a href="create_event.php" class="stat-card" style="text-decoration: none; border-color: rgba(110, 69, 226, 0.3);">
                    <i class="fa-solid fa-plus-circle" style="opacity: 0.2;"></i>
                    <h3 style="color: var(--primary);">New Event</h3>
                    <p style="font-size: 0.9rem; color: rgba(255,255,255,0.5); margin-top: 10px;">Launch a new competition</p>
                </a>
                <a href="manage_colleges.php" class="stat-card" style="text-decoration: none;">
                    <i class="fa-solid fa-school" style="opacity: 0.2;"></i>
                    <h3 style="color: var(--secondary);">Manage Colleges</h3>
                    <p style="font-size: 0.9rem; color: rgba(255,255,255,0.5); margin-top: 10px;">Add participating institutes</p>
                </a>
                <a href="declare_result.php" class="stat-card" style="text-decoration: none;">
                    <i class="fa-solid fa-trophy" style="opacity: 0.2;"></i>
                    <h3 style="color: #ffcc00;">Declare Winners</h3>
                    <p style="font-size: 0.9rem; color: rgba(255,255,255,0.5); margin-top: 10px;">Award points for events</p>
                </a>
            </div>
        </div>
        <?php else: ?>
        <div class="stat-card" style="width: 100%; min-height: 200px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, rgba(110, 69, 226, 0.1), rgba(136, 211, 206, 0.1));">
            <div style="text-align: center;">
                <h2 style="margin-bottom: 10px;">Ready for the Fest?</h2>
                <p style="color: rgba(255, 255, 255, 0.6); margin-bottom: 20px;">Explore upcoming events and battle for your college's glory.</p>
                <a href="view_events.php" class="btn" style="text-decoration: none; display: inline-block; width: auto; padding: 12px 30px;">Browse All Events</a>
            </div>
        </div>
        <?php endif; ?>
    </main>
</body>
</html>
