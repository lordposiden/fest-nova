<?php
session_start();
require_once 'db_connect.php';

// Fetch basic stats
$event_count = $conn->query("SELECT COUNT(*) as total FROM events")->fetch_assoc()['total'] ?? 0;
$college_count = $conn->query("SELECT COUNT(*) as total FROM colleges")->fetch_assoc()['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fest Nova | The Ultimate College Fest</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #6e45e2;
            --accent: #88d3ce;
            --bg: #050510;
            --glass: rgba(255, 255, 255, 0.03);
            --border: rgba(255, 255, 255, 0.1);
            --text: #ffffff;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Outfit', sans-serif; scroll-behavior: smooth; }
        
        body { background-color: var(--bg); color: var(--text); overflow-x: hidden; }

        /* Navbar */
        nav {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 25px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            background: linear-gradient(to bottom, rgba(5, 5, 16, 0.8), transparent);
            backdrop-filter: blur(10px);
        }

        .logo { font-size: 1.8rem; font-weight: 800; letter-spacing: -1px; background: linear-gradient(to right, var(--primary), var(--accent)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

        .nav-links { display: flex; gap: 40px; list-style: none; }
        .nav-links a { text-decoration: none; color: rgba(255,255,255,0.7); font-weight: 400; transition: 0.3s; font-size: 0.95rem; }
        .nav-links a:hover { color: var(--primary); }

        .btn-glow {
            padding: 12px 28px;
            background: var(--primary);
            color: white;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            box-shadow: 0 0 20px rgba(110, 69, 226, 0.4);
            transition: 0.3s ease;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .btn-glow:hover { transform: scale(1.05); box-shadow: 0 0 30px rgba(110, 69, 226, 0.6); }

        /* Hero Section */
        .hero {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
            background: radial-gradient(circle at center, rgba(110, 69, 226, 0.15), transparent 70%);
        }

        .hero-content { max-width: 900px; padding: 0 20px; z-index: 2; animation: fadeInUp 1s ease-out; }
        .hero h1 { font-size: 5rem; font-weight: 800; line-height: 1.1; margin-bottom: 25px; letter-spacing: -2px; }
        .hero h1 span { color: var(--accent); }
        .hero p { font-size: 1.25rem; color: rgba(255,255,255,0.6); margin-bottom: 40px; line-height: 1.6; }

        .cta-group { display: flex; gap: 20px; justify-content: center; }
        .btn-outline { padding: 12px 28px; border: 1px solid var(--border); color: white; border-radius: 50px; text-decoration: none; transition: 0.3s; background: var(--glass); }
        .btn-outline:hover { background: rgba(255,255,255,0.1); border-color: var(--primary); }

        /* Floating Blobs */
        .blob { position: absolute; border-radius: 50%; filter: blur(100px); z-index: 1; opacity: 0.4; animation: float 20s infinite alternate; }
        .blob-1 { width: 500px; height: 500px; background: var(--primary); top: -100px; left: -100px; }
        .blob-2 { width: 400px; height: 400px; background: var(--accent); bottom: -100px; right: -100px; animation-delay: -5s; }

        /* Stats Section */
        .stats-strip {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            padding: 80px 10%;
            background: rgba(255,255,255,0.02);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .stat-item { text-align: center; }
        .stat-item h2 { font-size: 3.5rem; color: var(--primary); }
        .stat-item p { color: rgba(255,255,255,0.4); text-transform: uppercase; letter-spacing: 2px; font-size: 0.8rem; margin-top: 5px; }

        /* Features Section */
        .features { padding: 120px 10%; text-align: center; }
        .section-tag { color: var(--primary); text-transform: uppercase; font-weight: 600; letter-spacing: 3px; font-size: 0.8rem; margin-bottom: 15px; display: block; }
        .features h2 { font-size: 3rem; margin-bottom: 60px; }

        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }
        .feature-card {
            background: var(--glass);
            border: 1px solid var(--border);
            padding: 50px 30px;
            border-radius: 30px;
            transition: 0.4s;
            text-align: left;
        }
        .feature-card:hover { transform: translateY(-15px); border-color: var(--primary); background: rgba(255, 255, 255, 0.05); }
        .feature-card i { font-size: 2.5rem; color: var(--accent); margin-bottom: 25px; }
        .feature-card h3 { font-size: 1.5rem; margin-bottom: 15px; }
        .feature-card p { color: rgba(255,255,255,0.5); line-height: 1.6; }

        /* Footer */
        footer { padding: 80px 10%; border-top: 1px solid var(--border); text-align: center; }
        .footer-logo { font-size: 1.5rem; font-weight: 800; margin-bottom: 20px; display: block; }
        .social-links { display: flex; justify-content: center; gap: 25px; margin-bottom: 40px; }
        .social-links i { font-size: 1.5rem; color: rgba(255,255,255,0.4); transition: 0.3s; cursor: pointer; }
        .social-links i:hover { color: var(--primary); }
        .copyright { color: rgba(255,255,255,0.2); font-size: 0.85rem; }

        @keyframes fadeInUp { from { opacity: 0; transform: translateY(50px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes float { from { transform: translate(0, 0); } to { transform: translate(100px, 50px); } }

        @media (max-width: 768px) {
            .hero h1 { font-size: 3.5rem; }
            .nav-links { display: none; }
            .stats-strip { grid-template-columns: 1fr; gap: 50px; }
        }
    </style>
</head>
<body>
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>

    <nav>
        <div class="logo">FEST NOVA</div>
        <ul class="nav-links">
            <li><a href="#events">Events</a></li>
            <li><a href="ranking.php">Leaderboard</a></li>
            <li><a href="register.php">Register</a></li>
        </ul>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php" class="btn-glow">Dashboard</a>
        <?php else: ?>
            <a href="login.php" class="btn-outline" style="margin-right:10px;">Login</a>
            <a href="register.php" class="btn-glow">Register</a>
        <?php endif; ?>
    </nav>

    <header class="hero">
        <div class="hero-content">
            <span class="section-tag">Experience the Future</span>
            <h1>The Grandest <span>College Fest</span> of 2024</h1>
            <p>Join thousands of students from over 50+ colleges in a massive celebration of talent, technology, and culture. Battle for glory, win points for your college, and create memories that last a lifetime.</p>
            <div class="cta-group">
                <a href="register.php" class="btn-glow">Join the Fest</a>
                <a href="view_events.php" class="btn-outline">Explore Events</a>
            </div>
        </div>
    </header>

    <section class="stats-strip">
        <div class="stat-item">
            <h2><?php echo $event_count; ?>+</h2>
            <p>Live Competitions</p>
        </div>
        <div class="stat-item">
            <h2><?php echo $college_count; ?>+</h2>
            <p>Colleges Participating</p>
        </div>
        <div class="stat-item">
            <h2>₹50K</h2>
            <p>Worth of Prizes</p>
        </div>
    </section>

    <section class="features" id="events">
        <span class="section-tag">What's Happening</span>
        <h2>Why You Should Join</h2>
        <div class="grid">
            <div class="feature-card">
                <i class="fa-solid fa-microchip"></i>
                <h3>Technical Sprints</h3>
                <p>From 24-hour Hackathons to Robotics, prove your technical prowess on a national stage.</p>
            </div>
            <div class="feature-card">
                <i class="fa-solid fa-masks-theater"></i>
                <h3>Cultural Bliss</h3>
                <p>Express yourself through music, dance, and theater. The stage is yours to conquer.</p>
            </div>
            <div class="feature-card">
                <i class="fa-solid fa-ranking-star"></i>
                <h3>College Ranking</h3>
                <p>Every win earned by a student adds to their college's total score. Represent your alma mater with pride.</p>
            </div>
        </div>
    </section>

    <footer>
        <span class="logo footer-logo">FEST NOVA</span>
        <div class="social-links">
            <i class="fa-brands fa-instagram"></i>
            <i class="fa-brands fa-twitter"></i>
            <i class="fa-brands fa-linkedin"></i>
            <i class="fa-brands fa-discord"></i>
        </div>
        <p class="copyright">&copy; 2024 Fest Nova Management System. Created for high-performance excellence.</p>
    </footer>
</body>
</html>
