<?php
session_start();
require_once 'db_connect.php';

$is_logged_in = isset($_SESSION['user_id']);
$user_role = $is_logged_in ? $_SESSION['role'] : 'guest';

// Fetch colleges sorted by points
$query = "SELECT name, total_points FROM colleges ORDER BY total_points DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ranking | Fest Nova</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .header { margin-bottom: 40px; }
        .header h1 { font-size: 2.22rem; margin-bottom: 8px; }

        .ranking-card {
            background: var(--glass);
            backdrop-filter: blur(15px);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 30px;
            animation: fadeIn 0.8s ease-out;
        }

        .ranking-table { width: 100%; border-collapse: collapse; overflow: hidden; border-radius: 15px; }
        .ranking-table th { text-align: left; padding: 20px; color: rgba(255, 255, 255, 0.5); font-weight: 400; border-bottom: 1px solid var(--border); font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px; }
        .ranking-table td { padding: 20px; border-bottom: 1px solid var(--border); color: var(--text); }
        .ranking-table tr { transition: all 0.3s ease; }
        .ranking-table tr:hover { background: rgba(255, 255, 255, 0.03); transform: scale(1.005); }

        .rank-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            font-weight: 600;
            font-size: 0.9rem;
        }

        /* Rank Colors */
        .rank-1 .rank-num { background: #ffd700; color: #000; box-shadow: 0 0 15px rgba(255, 215, 0, 0.4); }
        .rank-2 .rank-num { background: #c0c0c0; color: #000; box-shadow: 0 0 15px rgba(192, 192, 192, 0.4); }
        .rank-3 .rank-num { background: #cd7f32; color: #000; box-shadow: 0 0 15px rgba(205, 127, 50, 0.4); }
        .rank-other .rank-num { background: var(--glass); border: 1px solid var(--border); }

        .points-badge {
            background: rgba(110, 69, 226, 0.1);
            color: var(--primary);
            padding: 4px 12px;
            border-radius: 8px;
            font-weight: 600;
            border: 1px solid rgba(110, 69, 226, 0.2);
        }

        .rank-1, .rank-2, .rank-3 { background: rgba(255, 215, 0, 0.03); }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        .crown { margin-right: 10px; font-size: 1.2rem; }
        .rank-1 .crown { color: #ffd700; }
        .rank-2 .crown { color: #c0c0c0; }
        .rank-3 .crown { color: #cd7f32; }

        @media (max-width: 600px) {
            .sidebar { display: none; }
            .main-content { padding: 20px; }
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <main class="main-content">
        <div class="header">
            <h1>Championship Leaderboard</h1>
            <p style="color: rgba(255, 255, 255, 0.5);">Real-time college standing and total points.</p>
        </div>

        <div class="ranking-card">
            <table class="ranking-table">
                <thead>
                    <tr>
                        <th width="15%">Rank</th>
                        <th>College Name</th>
                        <th width="20%">Total Points</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($result->num_rows > 0): 
                        $rank_counter = 1;
                        while($row = $result->fetch_assoc()): 
                            $class = ($rank_counter <= 3) ? "rank-$rank_counter" : "rank-other";
                            $icon = "";
                            if ($rank_counter == 1) $icon = "<i class='fa-solid fa-crown crown'></i>";
                            elseif ($rank_counter == 2) $icon = "<i class='fa-solid fa-award crown'></i>";
                            elseif ($rank_counter == 3) $icon = "<i class='fa-solid fa-trophy crown'></i>";
                    ?>
                        <tr class="<?php echo $class; ?>">
                            <td><span class="rank-num"><?php echo $rank_counter; ?></span></td>
                            <td>
                                <?php echo $icon; ?>
                                <strong><?php echo htmlspecialchars($row['name']); ?></strong>
                            </td>
                            <td><span class="points-badge"><?php echo $row['total_points']; ?> PT</span></td>
                        </tr>
                    <?php 
                        $rank_counter++;
                        endwhile; 
                    else: ?>
                        <tr>
                            <td colspan="3" style="text-align: center; color: rgba(255,255,255,0.3); padding: 50px;">
                                <i class="fa-solid fa-hourglass-start" style="font-size: 2rem; margin-bottom: 15px;"></i><br>
                                Results are yet to be announced.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
