<?php
/**
 * Fest Nova - Common Sidebar Navigation
 * 
 * Included dynamically in all module pages.
 */
$current_page = basename($_SERVER['PHP_SELF']);
$is_logged_in = isset($_SESSION['user_id']);
$user_role = $is_logged_in ? $_SESSION['role'] : 'guest';
?>
<nav class="sidebar">
    <a href="index.php" style="text-decoration: none;"><div class="logo">FEST NOVA</div></a>
    <div class="nav-links">
        <a href="index.php" class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-house"></i> <span>Home</span>
        </a>
        <a href="view_events.php" class="nav-link <?php echo ($current_page == 'view_events.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-calendar-days"></i> <span>Events</span>
        </a>
        <a href="ranking.php" class="nav-link <?php echo ($current_page == 'ranking.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-award"></i> <span>Leaderboard</span>
        </a>

        <?php if ($is_logged_in): ?>
            <div style="margin: 20px 0 10px 20px; font-size: 0.7rem; text-transform: uppercase; color: rgba(255,255,255,0.3); letter-spacing: 1px;">User Access</div>
            <a href="dashboard.php" class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                <i class="fa-solid fa-gauge"></i> <span>Dashboard</span>
            </a>

            <?php if ($user_role === 'admin'): ?>
                <div style="margin: 20px 0 10px 20px; font-size: 0.7rem; text-transform: uppercase; color: rgba(255,255,255,0.3); letter-spacing: 1px;">Admin Control</div>
                <a href="manage_colleges.php" class="nav-link <?php echo ($current_page == 'manage_colleges.php') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-school"></i> <span>Colleges</span>
                </a>
                <a href="create_event.php" class="nav-link <?php echo ($current_page == 'create_event.php') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-plus-circle"></i> <span>Create Event</span>
                </a>
                <a href="assign_volunteers.php" class="nav-link <?php echo ($current_page == 'assign_volunteers.php') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-user-shield"></i> <span>Volunteers</span>
                </a>
                <a href="declare_result.php" class="nav-link <?php echo ($current_page == 'declare_result.php') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-bullhorn"></i> <span>Results</span>
                </a>
                <a href="participants.php" class="nav-link <?php echo ($current_page == 'participants.php') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-users"></i> <span>Participants</span>
                </a>
            <?php endif; ?>
            
            <a href="logout.php" class="nav-link" style="margin-top: 50px;">
                <i class="fa-solid fa-right-from-bracket"></i> <span>Logout</span>
            </a>
        <?php else: ?>
            <div style="margin: 20px 0 10px 20px; font-size: 0.7rem; text-transform: uppercase; color: rgba(255,255,255,0.3); letter-spacing: 1px;">Guest Access</div>
            <a href="login.php" class="nav-link">
                <i class="fa-solid fa-right-to-bracket"></i> <span>Login</span>
            </a>
            <a href="register.php" class="nav-link">
                <i class="fa-solid fa-user-plus"></i> <span>Sign Up</span>
            </a>
        <?php endif; ?>
    </div>
</nav>
