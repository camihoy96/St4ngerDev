<?php

require 'dbconn.php';
require 'auth.php';

$user_name = $_SESSION['user_name'];

// Query total messages
$sql = "SELECT COUNT(*) AS total FROM messages";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$total_messages = $row['total'];

// Query how many messages were added this week (optional trend)
$sql_week = "SELECT COUNT(*) AS weekly_total 
             FROM messages 
             WHERE YEARWEEK(date_sent, 1) = YEARWEEK(CURDATE(), 1)";
$result_week = $conn->query($sql_week);
$row_week = $result_week->fetch_assoc();
$weekly_messages = $row_week['weekly_total'];

// Track the visitor
$ip = $_SERVER['REMOTE_ADDR'];

// Insert only if not already logged today
$sql_check = "SELECT * FROM visitors WHERE ip_address='$ip' AND DATE(visit_time)=CURDATE()";
$result_check = $conn->query($sql_check);

if ($result_check->num_rows == 0) {
    $conn->query("INSERT INTO visitors (ip_address) VALUES ('$ip')");
}

// =============================
// Get total visitors
// =============================
$sql_total = "SELECT COUNT(*) AS total FROM visitors";
$result_total = $conn->query($sql_total);
$total_visitors = 0;
if ($result_total && $row_total = $result_total->fetch_assoc()) {
    $total_visitors = $row_total['total'];
}

// =============================
// Get today's visitors
// =============================
$sql_today = "SELECT COUNT(*) AS today_total FROM visitors WHERE DATE(visit_time) = CURDATE()";
$result_today = $conn->query($sql_today);
$today_visitors = 0;
if ($result_today && $row_today = $result_today->fetch_assoc()) {
    $today_visitors = $row_today['today_total'];
}

// Count all active projects
// =============================
$sql_active = "SELECT COUNT(*) AS total_active FROM projects WHERE status = 'Active'";
$result_active = $conn->query($sql_active);
$total_active = 0;
if ($result_active && $row_active = $result_active->fetch_assoc()) {
    $total_active = $row_active['total_active'];
}

// =============================
// Count newly added projects (this week)
// =============================
$sql_new = "SELECT COUNT(*) AS new_projects 
             FROM projects 
             WHERE YEARWEEK(date_created, 1) = YEARWEEK(CURDATE(), 1)";
$result_new = $conn->query($sql_new);
$new_projects = 0;
if ($result_new && $row_new = $result_new->fetch_assoc()) {
    $new_projects = $row_new['new_projects'];
}

// ===== Pending Tasks =====
$pending_sql = "SELECT COUNT(*) AS total_pending FROM tasks WHERE status='Pending'";
$completed_sql = "SELECT COUNT(*) AS total_completed FROM tasks WHERE status='Completed' AND DATE(created_at) = CURDATE()";

$pending_result = $conn->query($pending_sql);
$completed_result = $conn->query($completed_sql);

$total_pending = ($pending_result->num_rows > 0) ? $pending_result->fetch_assoc()['total_pending'] : 0;
$completed_today = ($completed_result->num_rows > 0) ? $completed_result->fetch_assoc()['total_completed'] : 0;

// Fetch latest messages
$messages_sql = "SELECT name, subject, date_sent FROM messages ORDER BY date_sent DESC LIMIT 3";
$messages_result = $conn->query($messages_sql);

// Fetch recent visitors
$visitors_sql = "SELECT ip_address, visit_time FROM visitors ORDER BY visit_time DESC LIMIT 2";
$visitors_result = $conn->query($visitors_sql);

// Count unread messages
$sql_unread = "SELECT COUNT(*) AS unread_count FROM messages WHERE is_read = 0";
$result_unread = $conn->query($sql_unread);
$row_unread = $result_unread->fetch_assoc();

// Load site settings from database
$result = $conn->query("SELECT site_title FROM site_settings WHERE id = 1");
if ($result && $result->num_rows > 0) {
    $settings = $result->fetch_assoc();
}
$unread_count = $row_unread['unread_count'];

$first_letter = strtoupper(substr($user_name, 0, 1));
$user_id = intval($_SESSION['user_id']);

// ✅ Fetch user details from database
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
// ✅ Get user avatar if exists
$avatar_path = "assets/images/avatars/{$user_id}.png";
$default_avatar = "assets/images/user.png";
$has_custom_avatar = file_exists($avatar_path);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | St4nger Devs</title>
    <link rel="stylesheet" href="../css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #075aae;
            --primary-dark: #054a8c;
            --secondary: #02CA02;
            --accent: #ff6b00;
            --light: #f8f9fa;
            --dark: #0a192f;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --white: #ffffff;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #f0f2f5;
            color: var(--dark);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100vh;
            background: linear-gradient(180deg, var(--dark) 0%, #172a45 100%);
            color: #fff;
            display: flex;
            flex-direction: column;
            padding-top: 25px;
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
        }

        .sidebar-header {
            padding: 0 25px 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .sidebar-header h2 {
            font-size: 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-logo {
            width: 70px;
            height: 70px;
            border-radius: 12px;
            object-fit: cover;
            transform: scale(1.3);
            transition: transform 0.3s ease;
        }

        .sidebar-logo:hover {
            transform: scale(1.05);
        }

        .sidebar-nav {
            flex: 1;
            width: 100%;
        }

        .sidebar-nav a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 16px 25px;
            transition: var(--transition);
            font-weight: 500;
            border-left: 4px solid transparent;
            position: relative;
        }

        .sidebar-nav a:hover {
            background: rgba(255, 255, 255, 0.05);
            color: var(--white);
            padding-left: 30px;
            border-left: 4px solid var(--primary);
        }

        .sidebar-nav a.active {
            background: rgba(7, 90, 174, 0.15);
            color: var(--white);
            border-left: 10px solid rgba(115, 255, 0, 1);
        }

        .sidebar-nav a i {
            width: 20px;
            text-align: center;
            font-size: 18px;
        }

        /* Fixed Notification Badge */
        .nav-link {
            position: relative;
        }

        .notif-badge {
            background: #73ff00;
            color: #030303;
            font-size: 0.7rem;
            font-weight: bold;
            border-radius: 50%;
            padding: 3px 6px;
            position: absolute;
            top: 8px;
            right: 25px;
            min-width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 8px rgba(115, 255, 0, 0.6);
            animation: pulse 1.5s infinite;
        }

        .action-btn {
            position: relative;
        }

        .action-btn .notif-badge {
            top: -5px;
            right: -5px;
            background: #ff4444;
            color: white;
            font-size: 0.6rem;
            padding: 2px 5px;
            min-width: 16px;
            height: 16px;
        }

        /* Subtle pulse effect */
        @keyframes pulse {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.1); opacity: 0.8; }
            100% { transform: scale(1); opacity: 1; }
        }

        /* Main Content */
        .main {
            margin-left: 280px;
            padding: 30px;
            transition: var(--transition);
            min-height: 100vh;
        }

        .header {
            background: var(--white);
            padding: 25px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow);
            border-radius: 12px;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 28px;
            font-weight: 600;
            color: var(--dark);
        }

        /* User Dropdown */
        .user-dropdown {
            position: relative;
            display: inline-block;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            background: var(--light);
            padding: 12px 20px;
            border-radius: 30px;
            font-weight: 500;
            transition: var(--transition);
        }

        .user-info:hover {
            background: var(--light-gray);
            transform: translateY(-2px);
        }

        .user-info i.fa-user-circle {
            color: var(--primary);
            font-size: 22px;
        }

        /* Updated User Avatar in Header */
        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: var(--white);
            font-size: 16px;
            overflow: hidden;
            border: 2px solid var(--white);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }

        .user-avatar.has-image img {
            display: block;
        }

        .user-avatar.has-image .avatar-initial {
            display: none;
        }
        .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            background: var(--white);
            border-radius: 8px;
            box-shadow: var(--shadow);
            margin-top: 10px;
            min-width: 180px;
            z-index: 1000;
            overflow: hidden;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: var(--danger);
            text-decoration: none;
            transition: var(--transition);
            font-weight: 500;
        }

        .logout-btn:hover {
            background: var(--danger);
            color: var(--white);
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--white);
            padding: 25px;
            border-radius: 12px;
            box-shadow: var(--shadow);
            text-align: center;
            transition: var(--transition);
            border-top: 4px solid var(--primary);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .stat-card.messages {
            border-top-color: var(--primary);
        }

        .stat-card.users {
            border-top-color: var(--secondary);
        }

        .stat-card.sessions {
            border-top-color: var(--accent);
        }

        .stat-card.projects {
            border-top-color: var(--warning);
        }

        .stat-card i {
            font-size: 32px;
            margin-bottom: 15px;
            padding: 20px;
            border-radius: 12px;
            transition: var(--transition);
        }

        .stat-card.messages i {
            background: rgba(7, 90, 174, 0.1);
            color: var(--primary);
        }

        .stat-card.users i {
            background: rgba(2, 202, 2, 0.1);
            color: var(--secondary);
        }

        .stat-card.sessions i {
            background: rgba(255, 107, 0, 0.1);
            color: var(--accent);
        }

        .stat-card.projects i {
            background: rgba(255, 193, 7, 0.1);
            color: var(--warning);
        }

        .stat-card h4 {
            font-size: 14px;
            color: var(--gray);
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-card .number {
            font-size: 32px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .stat-card .trend {
            font-size: 14px;
            font-weight: 500;
        }

        .trend.up {
            color: var(--success);
        }

        .trend.down {
            color: var(--danger);
        }

        /* Dashboard Content */
        .dashboard-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
        }

        .card {
            background: var(--white);
            padding: 30px;
            border-radius: 12px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            border-top: 4px solid var(--primary);
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        .card h3 {
            margin-bottom: 20px;
            font-size: 20px;
            font-weight: 600;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .card h3 i {
            color: var(--primary);
        }

        /* Activity List */
        .activity-list {
            list-style: none;
        }

        .activity-list li {
            padding: 16px 0;
            border-bottom: 1px solid var(--light-gray);
            display: flex;
            align-items: center;
            gap: 15px;
            transition: var(--transition);
        }

        .activity-list li:hover {
            background: var(--light);
            margin: 0 -20px;
            padding: 16px 20px;
            border-radius: 8px;
        }

        .activity-list li:last-child {
            border-bottom: none;
        }

        .activity-list i {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(7, 90, 174, 0.1);
            color: var(--primary);
            transition: var(--transition);
        }

        .activity-list li:hover i {
            background: var(--primary);
            color: var(--white);
            transform: scale(1.1);
        }

        .activity-time {
            font-size: 12px;
            color: var(--gray);
            margin-top: 4px;
        }

        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .action-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: var(--light);
            border: 2px solid transparent;
            border-radius: 10px;
            text-decoration: none;
            color: var(--dark);
            transition: var(--transition);
            text-align: center;
            position: relative;
        }

        .action-btn:hover {
            background: var(--primary);
            color: var(--white);
            transform: translateY(-3px);
            border-color: var(--primary);
        }

        .action-btn i {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .action-btn span {
            font-size: 14px;
            font-weight: 500;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .sidebar {
                width: 80px;
            }
            
            .sidebar-header h2 span,
            .sidebar-nav a span {
                display: none;
            }
            
            .sidebar-nav a {
                justify-content: center;
                padding: 18px;
            }
            
            .sidebar-nav a i {
                font-size: 20px;
            }

            .notif-badge {
                top: 8px;
                right: 8px;
            }
            
            .main {
                margin-left: 80px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 0;
            }
            
            .main {
                margin-left: 0;
                padding: 20px;
            }
            
            .header {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .stats-grid,
            .dashboard-content {
                grid-template-columns: 1fr;
            }
            
            .quick-actions {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .main {
                padding: 15px;
            }
            
            .header {
                padding: 20px;
            }
            
            .header h1 {
                font-size: 24px;
            }
            
            .stat-card,
            .card {
                padding: 20px;
            }
            
            .quick-actions {
                grid-template-columns: 1fr;
            }
        }

        /* Animation for numbers */
        @keyframes countUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .number {
            animation: countUp 0.8s ease-out;
        }

        .flash-message {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 14px 18px;
    border-radius: 8px;
    color: #fff;
    font-weight: 500;
    font-family: Arial, sans-serif;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    z-index: 9999;
    opacity: 1;
    transition: opacity 0.6s ease;
}

/* Success style */
.flash-message.success {
    background-color: #28a745; /* Green */
    font-size: 34px;
}

/* Error style */
.flash-message.error {
    background-color: #dc3545; /* Red */
    font-size: 34px;
}

/* Optional: fade-in effect */
.flash-message {
    animation: fadeIn 0.4s ease;
    font-size: 34px;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

    </style>
</head>
<?php
if (isset($_SESSION['flash_message'])) {
    $message = $_SESSION['flash_message']['text'];
    $type = $_SESSION['flash_message']['type'];
    unset($_SESSION['flash_message']); // Remove message after displaying
    echo "
    <div class='flash-message $type'>
        <span>$message</span>
    </div>
    <script>
        // Auto-hide message after 3 seconds
        setTimeout(() => {
            const msg = document.querySelector('.flash-message');
            if (msg) {
                msg.style.opacity = '0';
                setTimeout(() => msg.remove(), 600);
            }
        }, 3000);
    </script>
    ";
}
?>

<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>
                <img src="../image/logo.png" alt="St4nger Logo" class="sidebar-logo">
                <span><?php echo htmlspecialchars($settings['site_title']); ?> Dashboard</span>
            </h2>
        </div>
        
        <div class="sidebar-nav">
            <a href="home.php" class="active"><i class="fa-solid fa-gauge-high"></i> <span>Dashboard</span></a>
            <a href="message.php" class="nav-link">
                <i class="fa-solid fa-envelope"></i>
                <span>Messages</span>
                <?php if ($unread_count > 0): ?>
                    <span class="notif-badge"><?php echo $unread_count; ?></span>
                <?php endif; ?>
            </a>
            <a href="../portfolio/port.php"><i class="fa-solid fa-briefcase"></i> <span>Portfolio</span></a>
            <a href="../analytic/analytic.php"><i class="fa-solid fa-chart-bar"></i> <span>Analytics</span></a>
            <a href="../settings/settings.php"><i class="fa-solid fa-gear"></i> <span>Settings</span></a>
        </div>
    </div>

    <div class="main">
        <div class="header">
            <h1>Welcome Back, <?php echo htmlspecialchars($user_name); ?>! 👋</h1>
            <div class="user-dropdown">
                <div class="user-info" onclick="toggleDropdown()">
                    <div class="user-avatar <?php echo $has_custom_avatar ? 'has-image' : ''; ?>">
                    <?php if ($has_custom_avatar): ?>
                        <img src="<?php echo $avatar_path; ?>?<?php echo time(); ?>" alt="Profile Photo">
                    <?php endif; ?>
                    <div class="avatar-initial"><?php echo $first_letter; ?></div>
                </div>
                <span><?php echo htmlspecialchars($user_name); ?></span>
                <i class="fa-solid fa-caret-down"></i>
                </div>
                <div id="dropdownMenu" class="dropdown-menu">
                    <a href="profile.php" class="logout-btn">
    <i class="fa-solid fa-user"></i><span>Profile</span>
</a>
                        
<?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin'): ?>
    <a href="user.php" class="logout-btn">
        <i class="fa-solid fa-user"></i><span>Manage Users</span>
    </a>
<?php endif; ?>

                    <a href="../logout.php" class="logout-btn">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Logout</span>
                    </a>
                   
                </div>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card messages">
                <i class="fa-solid fa-envelope"></i>
                <h4>Total Messages</h4>
                <div class="number"><?php echo $total_messages; ?></div>
                <div class="trend up">+<?php echo $weekly_messages; ?> this week</div>
            </div>
            <div class="stat-card users">
                <i class="fa-solid fa-users"></i>
                <h4>Website Visitors</h4>
                <div class="number"><?php echo number_format($total_visitors); ?></div>
                <div class="trend up">+<?php echo $today_visitors; ?> today</div>
            </div>
            <div class="stat-card sessions">
                <i class="fa-solid fa-code"></i>
                <h4>Active Projects</h4>
                <div class="number"><?php echo $total_active; ?></div>
                <div class="trend up">+<?php echo $new_projects; ?> new</div>
            </div>
            <div class="stat-card projects">
                <i class="fa-solid fa-clock"></i>
                <h4>Pending Tasks</h4>
                <div class="number"><?php echo $total_pending; ?></div>
                <div class="trend down">-<?php echo $completed_today; ?> completed today</div>
            </div>
        </div>

        <div class="dashboard-content">
            <div class="card">
                <h3><i class="fa-solid fa-chart-line"></i> Overview</h3>
                <p>Welcome to your <strong>St4nger Dev Dashboard</strong>! Manage your portfolio, track performance, respond to clients, and customize your settings — all in one place.</p>
                
                <div class="quick-actions">
                    <a href="message.php" class="action-btn">
                        <i class="fa-solid fa-envelope"></i>
                        <span>Messages</span>
                        <?php if ($unread_count > 0): ?>
                            <span class="notif-badge"><?php echo $unread_count; ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="../portfolio/port.php" class="action-btn">
                        <i class="fa-solid fa-briefcase"></i>
                        <span>Portfolio</span>
                    </a>
                    <a href="../analytic/analytic.php" class="action-btn">
                        <i class="fa-solid fa-chart-bar"></i>
                        <span>Analytics</span>
                    </a>
                    <a href="../settings/settings.php" class="action-btn">
                        <i class="fa-solid fa-gear"></i>
                        <span>Settings</span>
                    </a>
                </div>
            </div>

            <div class="card recent-activity">
                <h3><i class="fa-solid fa-bell"></i> Recent Activity</h3>
                <ul class="activity-list">
                    <!-- Recent Messages -->
                    <?php if ($messages_result->num_rows > 0): ?>
                        <?php while ($msg = $messages_result->fetch_assoc()): ?>
                            <li>
                                <i class="fa-solid fa-message"></i>
                                <div>
                                    <strong>New message from <?php echo htmlspecialchars($msg['name']); ?></strong>
                                    <div class="activity-time">
                                        <?php echo date("M d, h:i A", strtotime($msg['date_sent'])); ?>
                                    </div>
                                </div>
                            </li>
                        <?php endwhile; ?>
                    <?php endif; ?>

                    <!-- Recent Visitors -->
                    <?php if ($visitors_result->num_rows > 0): ?>
                        <?php while ($visit = $visitors_result->fetch_assoc()): ?>
                            <li>
                                <i class="fa-solid fa-eye"></i>
                                <div>
                                    <strong>New visitor: <?php echo htmlspecialchars($visit['ip_address']); ?></strong>
                                    <div class="activity-time">
                                        <?php echo date("M d, h:i A", strtotime($visit['visit_time'])); ?>
                                    </div>
                                </div>
                            </li>
                        <?php endwhile; ?>
                    <?php endif; ?>

                    <!-- Example project update -->
                    <li>
                        <i class="fa-solid fa-code-merge"></i>
                        <div>
                            <strong>Project "Portfolio Site" updated</strong>
                            <div class="activity-time">Yesterday</div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        // Toggle dropdown
        function toggleDropdown() {
            const menu = document.getElementById('dropdownMenu');
            menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
        }

        // Close dropdown when clicking outside
        window.addEventListener('click', function(e) {
            const dropdown = document.querySelector('.user-dropdown');
            if (!dropdown.contains(e.target)) {
                document.getElementById('dropdownMenu').style.display = 'none';
            }
        });

        // Active navigation
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.sidebar-nav a');
            const currentPage = window.location.pathname.split('/').pop();
            
            navLinks.forEach(link => {
                const linkPage = link.getAttribute('href');
                if (linkPage === currentPage || (currentPage === 'home.php' && linkPage === 'home.php')) {
                    link.classList.add('active');
                }
                
                link.addEventListener('click', function() {
                    navLinks.forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                });
            });

            // Animate numbers on load
            const numbers = document.querySelectorAll('.number');
            numbers.forEach(number => {
                const target = parseInt(number.textContent);
                let current = 0;
                const increment = target / 50;
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    number.textContent = Math.floor(current);
                }, 30);
            });
        });
    </script>
</body>
</html>