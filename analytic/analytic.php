<?php
require 'dbconn.php';

require 'auth.php';

$user_name = $_SESSION['user_name'];

// Initialize variables
$table_exists = true;
$analytics_data = [];
$stats = [
    'total_visitors' => 0,
    'unique_visitors' => 0,
    'page_views' => 0,
    'bounce_rate' => 0
];

// Helper: calculate percentage change safely
function calcPercentChange($today, $yesterday) {
    if ($yesterday == 0) return 0;
    return round((($today - $yesterday) / $yesterday) * 100, 2);
}

try {
    // Check if analytics table exists
    $test_table = $conn->query("SELECT 1 FROM analytics_data LIMIT 1");
    
    // Fetch main stats (last 30 days)
    $stats_sql = "SELECT 
        COUNT(*) as total_visitors,
        COUNT(DISTINCT visitor_id) as unique_visitors,
        SUM(page_views) as total_page_views,
        AVG(bounce_rate) as avg_bounce_rate
        FROM analytics_data 
        WHERE date >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
    
    $stats_result = $conn->query($stats_sql);
    if ($stats_result && $stats_result->num_rows > 0) {
        $stats = $stats_result->fetch_assoc();
        $stats['bounce_rate'] = round($stats['avg_bounce_rate'], 1);
    }

    // ====== DAILY COMPARISONS (for % change) ======
    // Visitors today and yesterday
    $today_visitors = $conn->query("SELECT COUNT(*) AS cnt FROM analytics_data WHERE DATE(date)=CURDATE()")->fetch_assoc()['cnt'] ?? 0;
    $yesterday_visitors = $conn->query("SELECT COUNT(*) AS cnt FROM analytics_data WHERE DATE(date)=CURDATE()-INTERVAL 1 DAY")->fetch_assoc()['cnt'] ?? 0;
    $stats['visitor_change'] = calcPercentChange($today_visitors, $yesterday_visitors);

    // Unique visitors today and yesterday
    $today_unique = $conn->query("SELECT COUNT(DISTINCT visitor_id) AS cnt FROM analytics_data WHERE DATE(date)=CURDATE()")->fetch_assoc()['cnt'] ?? 0;
    $yesterday_unique = $conn->query("SELECT COUNT(DISTINCT visitor_id) AS cnt FROM analytics_data WHERE DATE(date)=CURDATE()-INTERVAL 1 DAY")->fetch_assoc()['cnt'] ?? 0;
    $stats['unique_change'] = calcPercentChange($today_unique, $yesterday_unique);

    // Page views today and yesterday
    $today_pageviews = $conn->query("SELECT SUM(page_views) AS cnt FROM analytics_data WHERE DATE(date)=CURDATE()")->fetch_assoc()['cnt'] ?? 0;
    $yesterday_pageviews = $conn->query("SELECT SUM(page_views) AS cnt FROM analytics_data WHERE DATE(date)=CURDATE()-INTERVAL 1 DAY")->fetch_assoc()['cnt'] ?? 0;
    $stats['pageview_change'] = calcPercentChange($today_pageviews, $yesterday_pageviews);

    // Bounce rate (today vs yesterday)
    $today_bounce = round($conn->query("SELECT AVG(bounce_rate) AS avg FROM analytics_data WHERE DATE(date)=CURDATE()")->fetch_assoc()['avg'] ?? 0, 2);
    $yesterday_bounce = round($conn->query("SELECT AVG(bounce_rate) AS avg FROM analytics_data WHERE DATE(date)=CURDATE()-INTERVAL 1 DAY")->fetch_assoc()['avg'] ?? 0, 2);
    $stats['bounce_change'] = calcPercentChange($yesterday_bounce, $today_bounce);

    // ====== Visitor Chart Data (last 30 days) ======
    $visitor_sql = "SELECT 
        DATE(date) as visit_date,
        COUNT(*) as visitors,
        COUNT(DISTINCT visitor_id) as unique_visitors
        FROM analytics_data 
        WHERE date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
        GROUP BY DATE(date)
        ORDER BY visit_date DESC
        LIMIT 30";
    
    $visitor_result = $conn->query($visitor_sql);
    $visitor_data = [];
    if ($visitor_result) {
        while ($row = $visitor_result->fetch_assoc()) {
            $visitor_data[] = $row;
        }
    }

    // ====== Top Pages ======
    $pages_sql = "SELECT 
        page_url,
        COUNT(*) as views,
        AVG(time_spent) as avg_time
        FROM analytics_data 
        WHERE date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
        GROUP BY page_url
        ORDER BY views DESC
        LIMIT 10";
    
    $pages_result = $conn->query($pages_sql);
    $top_pages = [];
    if ($pages_result) {
        while ($row = $pages_result->fetch_assoc()) {
            $top_pages[] = $row;
        }
    }

    // ====== Traffic Sources ======
    $sources_sql = "SELECT 
        traffic_source,
        COUNT(*) as visits,
        COUNT(DISTINCT visitor_id) as unique_visitors
        FROM analytics_data 
        WHERE date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
        GROUP BY traffic_source
        ORDER BY visits DESC";
    
    $sources_result = $conn->query($sources_sql);
    $traffic_sources = [];
    if ($sources_result) {
        while ($row = $sources_result->fetch_assoc()) {
            $traffic_sources[] = $row;
        }
    }

} catch (mysqli_sql_exception $e) {
    $table_exists = false;
}

// Load site settings from database
$result = $conn->query("SELECT site_title FROM site_settings WHERE id = 1");
if ($result && $result->num_rows > 0) {
    $settings = $result->fetch_assoc();
}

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
$avatar_path = "../admin/assets/images/avatars/{$user_id}.png";
$default_avatar = "assets/images/user.png";
$has_custom_avatar = file_exists($avatar_path);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics | St4nger Admin</title>
    <link rel="stylesheet" href="../css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="../js/chart.umd.min.js"></script>
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #7209b7;
            --dark: #0a192f;
            --light: #f8f9fa;
            --gray: #6c757d;
            --success: #4cc9f0;
            --warning: #f72585;
            --danger: #e63946;
            --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f2f5;
            color: #333;
            line-height: 1.6;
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

/* Wrapper for fixed logo size */
.sidebar-logo-container {
    width: 50px;   /* space reserved for logo */
    height: 50px;
    flex-shrink: 0; /* prevents shrinking */
    display: flex;
    align-items: center;
    justify-content: center;
}
/* Actual logo (can scale larger visually) */
.sidebar-header .sidebar-logo {
    width: 70px;       /* bigger visual size */
    height: 70px;
    border-radius: 12px;
    object-fit: cover;
    transform: scale(1.3); /* visually enlarge */
    transition: transform 0.3s ease;
}

.sidebar-header .sidebar-logo:hover {
    transform: scale(1.4); /* optional hover grow */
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
            gap: 12px;
            padding: 14px 25px;
            transition: var(--transition);
            font-weight: 500;
            border-left: 3px solid transparent;
        }

        .sidebar-nav a:hover {
            background: rgba(255, 255, 255, 0.05);
            color: white;
            padding-left: 28px;
        }

        .sidebar-nav a.active {
            background: rgba(67, 97, 238, 0.15);
            color: white;
            border-left: 10px solid rgba(115, 255, 0, 1);
        }

        .sidebar-nav a i {
            width: 20px;
            text-align: center;
            font-size: 18px;
        }

        /* Main content */
        .main {
            margin-left: 260px;
            padding: 25px;
            transition: var(--transition);
        }

        .header {
            background: #fff;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--card-shadow);
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 24px;
            font-weight: 600;
            color: var(--dark);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            background: var(--light);
            padding: 8px 16px;
            border-radius: 30px;
        }

        .user-info i {
            color: var(--primary);
            font-size: 20px;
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
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: var(--card-shadow);
            text-align: center;
            transition: var(--transition);
        }

        .stat-card:hover {
            transform: translateY(-3px);
        }

        .stat-card i {
            font-size: 28px;
            margin-bottom: 10px;
            padding: 15px;
            border-radius: 10px;
        }

        .stat-card.visitors i {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
        }

        .stat-card.unique i {
            background: rgba(76, 201, 240, 0.1);
            color: var(--success);
        }

        .stat-card.views i {
            background: rgba(114, 9, 183, 0.1);
            color: var(--secondary);
        }

        .stat-card.bounce i {
            background: rgba(230, 57, 70, 0.1);
            color: var(--danger);
        }

        .stat-card h4 {
            font-size: 14px;
            color: var(--gray);
            margin-bottom: 8px;
        }

        .stat-card .number {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark);
        }

        .stat-card .trend {
            font-size: 12px;
            margin-top: 5px;
        }

        .trend.up {
            color: var(--success);
        }

        .trend.down {
            color: var(--danger);
        }

        /* Analytics Content */
        .analytics-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
        }

        @media (max-width: 1200px) {
            .analytics-content {
                grid-template-columns: 1fr;
            }
        }

        .card {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            margin-bottom: 25px;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .card-header h3 {
            font-size: 18px;
            font-weight: 600;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-header h3 i {
            color: var(--primary);
        }

        .time-filter {
            display: flex;
            gap: 10px;
        }

        .time-btn {
            padding: 6px 12px;
            border: 1px solid #ddd;
            background: white;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            transition: var(--transition);
        }

        .time-btn.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        .time-btn:hover {
            border-color: var(--primary);
        }

        /* Chart Container */
        .chart-container {
            height: 300px;
            position: relative;
        }

        /* Data Tables */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .data-table th, .data-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .data-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: var(--dark);
        }

        .data-table tr:hover {
            background: #f8fbff;
        }

        .progress-bar {
            width: 100%;
            height: 6px;
            background: #e9ecef;
            border-radius: 3px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: var(--primary);
            border-radius: 3px;
        }

        /* Traffic Sources */
        .traffic-source {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .traffic-source:last-child {
            border-bottom: none;
        }

        .source-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .source-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 16px;
        }

        .source-icon.direct {
            background: var(--primary);
        }

        .source-icon.organic {
            background: var(--success);
        }

        .source-icon.social {
            background: var(--warning);
        }

        .source-icon.referral {
            background: var(--secondary);
        }

        .source-stats {
            text-align: right;
        }

        .source-stats .number {
            font-weight: 600;
            color: var(--dark);
        }

        .source-stats .percentage {
            font-size: 12px;
            color: var(--gray);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px;
            color: var(--gray);
        }

        .empty-state i {
            font-size: 64px;
            margin-bottom: 15px;
            color: #ddd;
        }

        .empty-state h3 {
            font-size: 20px;
            margin-bottom: 10px;
        }

        /* Database Setup */
        .database-setup {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            margin-bottom: 25px;
            border-left: 4px solid var(--warning);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                width: 80px;
                overflow: hidden;
            }
            
            .sidebar-header h2 span,
            .sidebar-nav a span {
                display: none;
            }
            
            .sidebar-nav a {
                justify-content: center;
                padding: 16px;
            }
            
            .sidebar-nav a i {
                font-size: 20px;
            }
            
            .logout-btn span {
                display: none;
            }
            
            .main {
                margin-left: 80px;
            }
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .card-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .time-filter {
                width: 100%;
                justify-content: space-between;
            }
        }

        @media (max-width: 576px) {
            .sidebar {
                width: 0;
            }
            
            .main {
                margin-left: 0;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

          .user-dropdown {
    position: relative;
    display: inline-block;
    font-family: 'Poppins', sans-serif;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    color: #333;
    font-weight: 500;
    transition: color 0.3s ease;
}

.user-info:hover {
    color: #007bff;
}

.user-info i.fa-caret-down {
    font-size: 0.9rem;
}

.dropdown-menu {
    display: none;
    position: absolute;
    right: 0;
    top: 100%;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    margin-top: 8px;
    min-width: 160px;
    z-index: 1000;
    overflow: hidden;
}

/* Styled Logout Button */
.logout-btn {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 10px;
    color: #e74c3c;
    font-weight: 300;
    text-decoration: none;
    transition: all 0.3s ease;
    background-color: #fff;
    border-top: 1px solid #eee;
}

.logout-btn i {
    font-size: 16px;
}

.logout-btn:hover {
    background-color: #e74c3c;
    color: #fff;
    transform: translateX(3px);
}

.logout-btn:hover i {
    color: #fff;
}
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>
        <img src="../image/logo.png" alt="Logo" class="sidebar-logo">
        <span><?php echo htmlspecialchars($settings['site_title']); ?> Analytics</span>
    </h2>
        </div>
        
        <div class="sidebar-nav">
            <a href="../admin/home.php"><i class="fa-solid fa-house"></i> <span>Dashboard</span></a>
            <a href="../portfolio/port.php"><i class="fa-solid fa-briefcase"></i> <span>Portfolio</span></a>
            <a href="../admin/message.php"><i class="fa-solid fa-envelope"></i> <span>Messages</span></a>
            <a href="../analytic/analytic.php" class="active"><i class="fa-solid fa-chart-bar"></i> <span>Analytics</span></a>
            <a href="../settings/settings.php"><i class="fa-solid fa-gear"></i> <span>Settings</span></a>
        </div>
        
    </div>

    <div class="main">
        <div class="header">
            <h1>Analytics Dashboard</h1>
            <!-- User Info Dropdown -->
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
    <a href="../admin/user.php" class="logout-btn">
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

        <?php if (!$table_exists): ?>
            <!-- Database Setup Required -->
            <div class="database-setup">
                <div class="card-header">
                    <h3><i class="fa-solid fa-database"></i> Database Setup Required</h3>
                </div>
                <div style="padding: 20px 0;">
                    <p>The analytics database table doesn't exist yet. You need to set it up first.</p>
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0;">
                        <h4>SQL Query to Create Table:</h4>
                        <pre style="background: #2d3748; color: white; padding: 15px; border-radius: 6px; overflow-x: auto;">
CREATE TABLE analytics_data (
    id INT AUTO_INCREMENT PRIMARY KEY,
    visitor_id VARCHAR(255) NOT NULL,
    page_url VARCHAR(500) NOT NULL,
    traffic_source VARCHAR(100),
    page_views INT DEFAULT 1,
    time_spent INT DEFAULT 0,
    bounce_rate DECIMAL(5,2) DEFAULT 0,
    date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    country VARCHAR(100),
    browser VARCHAR(100),
    device VARCHAR(50)
);</pre>
                    </div>
                    <button class="btn" onclick="createTable()" style="margin-top: 10px;">
                        <i class="fa-solid fa-plus"></i> Create Table Automatically
                    </button>
                </div>
            </div>
        <?php else: ?>
           <div class="stats-grid">
    <div class="stat-card visitors">
        <i class="fa-solid fa-users"></i>
        <h4>Total Visitors</h4>
        <div class="number"><?php echo number_format($stats['total_visitors']); ?></div>
        <div class="trend <?php echo ($stats['visitor_change'] >= 0) ? 'up' : 'down'; ?>">
            <i class="fa-solid fa-arrow-<?php echo ($stats['visitor_change'] >= 0) ? 'up' : 'down'; ?>"></i>
            <?php echo abs($stats['visitor_change']); ?>%
        </div>
    </div>

    <div class="stat-card unique">
        <i class="fa-solid fa-user-check"></i>
        <h4>Unique Visitors</h4>
        <div class="number"><?php echo number_format($stats['unique_visitors']); ?></div>
        <div class="trend <?php echo ($stats['unique_change'] >= 0) ? 'up' : 'down'; ?>">
            <i class="fa-solid fa-arrow-<?php echo ($stats['unique_change'] >= 0) ? 'up' : 'down'; ?>"></i>
            <?php echo abs($stats['unique_change']); ?>%
        </div>
    </div>

    <div class="stat-card views">
        <i class="fa-solid fa-eye"></i>
        <h4>Page Views</h4>
        <div class="number"><?php echo number_format($stats['total_page_views']); ?></div>
        <div class="trend <?php echo ($stats['pageview_change'] >= 0) ? 'up' : 'down'; ?>">
            <i class="fa-solid fa-arrow-<?php echo ($stats['pageview_change'] >= 0) ? 'up' : 'down'; ?>"></i>
            <?php echo abs($stats['pageview_change']); ?>%
        </div>
    </div>

    <div class="stat-card bounce">
        <i class="fa-solid fa-arrow-right-arrow-left"></i>
        <h4>Bounce Rate</h4>
        <div class="number"><?php echo $stats['bounce_rate']; ?>%</div>
        <div class="trend <?php echo ($stats['bounce_change'] >= 0) ? 'down' : 'up'; ?>">
            <i class="fa-solid fa-arrow-<?php echo ($stats['bounce_change'] >= 0) ? 'down' : 'up'; ?>"></i>
            <?php echo abs($stats['bounce_change']); ?>%
        </div>
    </div>
</div>


            <div class="analytics-content">
                <!-- Left Column -->
                <div>
                    <!-- Visitor Chart -->
                    <div class="card">
                        <div class="card-header">
                            <h3><i class="fa-solid fa-chart-line"></i> Visitor Overview</h3>
                            <div class="time-filter">
                                <button class="time-btn active">7D</button>
                                <button class="time-btn">30D</button>
                                <button class="time-btn">90D</button>
                            </div>
                        </div>
                        <div class="chart-container">
                            <canvas id="visitorChart"></canvas>
                        </div>
                    </div>

                    <!-- Top Pages -->
                    <div class="card">
                        <div class="card-header">
                            <h3><i class="fa-solid fa-file"></i> Top Pages</h3>
                        </div>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Page</th>
                                    <th>Views</th>
                                    <th>Avg. Time</th>
                                    <th>Progress</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($top_pages)): ?>
                                    <?php foreach ($top_pages as $page): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($page['page_url']); ?></td>
                                            <td><?php echo number_format($page['views']); ?></td>
                                            <td><?php echo round($page['avg_time'] / 60, 1); ?>m</td>
                                            <td style="width: 100px;">
                                                <div class="progress-bar">
                                                    <div class="progress-fill" style="width: <?php echo min(($page['views'] / $stats['total_page_views']) * 100, 100); ?>%"></div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" style="text-align: center; color: var(--gray);">No data available</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Right Column -->
                <div>
                    <!-- Traffic Sources -->
                    <div class="card">
                        <div class="card-header">
                            <h3><i class="fa-solid fa-traffic-light"></i> Traffic Sources</h3>
                        </div>
                        <div>
                            <?php if (!empty($traffic_sources)): ?>
                                <?php foreach ($traffic_sources as $source): ?>
                                    <div class="traffic-source">
                                        <div class="source-info">
                                            <div class="source-icon <?php echo strtolower($source['traffic_source'] ?? 'direct'); ?>">
                                                <i class="fa-solid fa-<?php echo getSourceIcon($source['traffic_source'] ?? 'direct'); ?>"></i>
                                            </div>
                                            <div>
                                                <div style="font-weight: 500;"><?php echo htmlspecialchars($source['traffic_source'] ?? 'Direct'); ?></div>
                                                <div style="font-size: 12px; color: var(--gray);"><?php echo number_format($source['unique_visitors']); ?> unique</div>
                                            </div>
                                        </div>
                                        <div class="source-stats">
                                            <div class="number"><?php echo number_format($source['visits']); ?></div>
                                            <div class="percentage">
                                                <?php echo round(($source['visits'] / $stats['total_visitors']) * 100, 1); ?>%
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="empty-state" style="padding: 20px;">
                                    <i class="fa-solid fa-chart-pie"></i>
                                    <p>No traffic data available</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Device Breakdown -->
                    <div class="card">
                        <div class="card-header">
                            <h3><i class="fa-solid fa-mobile-screen"></i> Device Breakdown</h3>
                        </div>
                        <div class="chart-container">
                            <canvas id="deviceChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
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
        function createTable() {
            if (confirm('This will create the analytics_data table in your database. Continue?')) {
                fetch('create_analytics_table.php')
                    .then(response => response.json())
                    .then(data => {
                        alert(data.message);
                        if (data.success) {
                            location.reload();
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error creating table');
                    });
            }
        }

        // Initialize charts when table exists
        <?php if ($table_exists): ?>
        document.addEventListener('DOMContentLoaded', function() {
            // Visitor Chart
            const visitorCtx = document.getElementById('visitorChart').getContext('2d');
            const visitorChart = new Chart(visitorCtx, {
                type: 'line',
                data: {
                    labels: <?php echo json_encode(array_column(array_reverse($visitor_data), 'visit_date')); ?>,
                    datasets: [
                        {
                            label: 'Visitors',
                            data: <?php echo json_encode(array_column(array_reverse($visitor_data), 'visitors')); ?>,
                            borderColor: '#4361ee',
                            backgroundColor: 'rgba(67, 97, 238, 0.1)',
                            tension: 0.4,
                            fill: true
                        },
                        {
                            label: 'Unique Visitors',
                            data: <?php echo json_encode(array_column(array_reverse($visitor_data), 'unique_visitors')); ?>,
                            borderColor: '#4cc9f0',
                            backgroundColor: 'rgba(76, 201, 240, 0.1)',
                            tension: 0.4,
                            fill: true
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

            // Device Chart
            const deviceCtx = document.getElementById('deviceChart').getContext('2d');
            const deviceChart = new Chart(deviceCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Desktop', 'Mobile', 'Tablet'],
                    datasets: [{
                        data: [65, 25, 10],
                        backgroundColor: [
                            '#4361ee',
                            '#4cc9f0',
                            '#7209b7'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // Time filter buttons
            document.querySelectorAll('.time-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.querySelectorAll('.time-btn').forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    // In a real app, you would fetch new data based on the selected time range
                });
            });
        });
        <?php endif; ?>
    </script>
</body>
</html>

<?php
// Helper function to get icons for traffic sources
function getSourceIcon($source) {
    $icons = [
        'Direct' => 'direct',
        'Organic Search' => 'search',
        'Social Media' => 'share-alt',
        'Email' => 'envelope',
        'Referral' => 'external-link-alt'
    ];
    
    $defaultIcon = 'direct';
    $sourceKey = $source ?? 'Direct';
    
    return $icons[$sourceKey] ?? $defaultIcon;
}
?>