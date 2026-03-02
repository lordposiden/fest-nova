session_start();
require_once 'db_connect.php';

$is_logged_in = isset($_SESSION['user_id']);
$user_role = $is_logged_in ? $_SESSION['role'] : 'guest';

$result = $conn->query("SELECT * FROM events ORDER BY event_date ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Events | Fest Nova</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .header { margin-bottom: 40px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { font-size: 2.2rem; }

        .events-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        .event-card {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 30px;
            position: relative;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex;
            flex-direction: column;
        }

        .event-card:hover { transform: translateY(-10px); border-color: var(--primary); box-shadow: 0 0 30px rgba(110, 69, 226, 0.2); }

        .category-tag {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(110, 69, 226, 0.2);
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.75rem;
            border: 1px solid rgba(110, 69, 226, 0.3);
            color: #a277ff;
        }

        .event-card h3 { font-size: 1.5rem; margin-bottom: 12px; margin-top: 10px; color: var(--text); }
        .event-card .description { color: rgba(255, 255, 255, 0.6); font-size: 0.95rem; line-height: 1.6; margin-bottom: 20px; flex-grow: 1; }

        .event-info { border-top: 1px solid var(--border); padding-top: 15px; display: flex; justify-content: space-between; align-items: center; }
        .info-item { display: flex; align-items: center; gap: 10px; font-size: 0.9rem; color: rgba(255, 255, 255, 0.7); }
        .info-item i { color: var(--primary); }

        .btn-register { width: 100%; margin-top: 20px; padding: 12px; background: white; color: black; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; }
        .btn-register:hover { background: var(--secondary); transform: scale(1.02); }

        .empty-state { text-align: center; padding: 100px 0; color: rgba(255, 255, 255, 0.3); grid-column: 1 / -1; }
        .empty-state i { font-size: 4rem; margin-bottom: 20px; }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-content { padding: 20px; }
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <main class="main-content">
        <div class="header">
            <div>
                <h1>Live Events</h1>
                <p style="color: rgba(255, 255, 255, 0.5);">Discover and participate in upcoming activities.</p>
            </div>
            <?php if ($user_role === 'admin'): ?>
            <a href="create_event.php" style="background: var(--primary); color: white; padding: 10px 20px; border-radius: 12px; text-decoration: none; font-weight: 500;">
                <i class="fa-solid fa-plus"></i> Add Event
            </a>
            <?php endif; ?>
        </div>

        <div class="events-grid">
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="event-card">
                        <div class="category-tag"><?php echo htmlspecialchars($row['category']); ?></div>
                        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                        <p class="description"><?php echo htmlspecialchars($row['description']); ?></p>
                        
                        <div class="event-info">
                            <div class="info-item">
                                <i class="fa-solid fa-calendar-alt"></i>
                                <?php echo date('M d, Y', strtotime($row['event_date'])); ?>
                            </div>
                            <div class="info-item">
                                <i class="fa-solid fa-ticket"></i>
                                ₹<?php echo number_format($row['reg_fee'], 2); ?>
                            </div>
                        </div>

                        <a href="payment.php?event_id=<?php echo $row['event_id']; ?>" class="btn-register" style="text-decoration:none; display:block; text-align:center;">Register Now</a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fa-solid fa-calendar-xmark"></i>
                    <h2>No events found</h2>
                    <p>Check back later for new additions!</p>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
