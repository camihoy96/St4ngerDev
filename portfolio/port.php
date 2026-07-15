<?php
require 'dbconn.php';

require 'auth.php';

$user_name = $_SESSION['user_name'];

// Fetch portfolio data from database
$portfolio_sql = "SELECT * FROM portfolio_items ORDER BY created_at DESC";
$portfolio_result = $conn->query($portfolio_sql);

// Fetch stats for dashboard
$total_items_sql = "SELECT COUNT(*) as total FROM portfolio_items";
$total_items_result = $conn->query($total_items_sql);
$total_items = $total_items_result->fetch_assoc()['total'];

$published_items_sql = "SELECT COUNT(*) as published FROM portfolio_items WHERE status = 'published'";
$published_items_result = $conn->query($published_items_sql);
$published_items = $published_items_result->fetch_assoc()['published'];

$featured_items_sql = "SELECT COUNT(*) as featured FROM portfolio_items WHERE featured = 1";
$featured_items_result = $conn->query($featured_items_sql);
$featured_items = $featured_items_result->fetch_assoc()['featured'];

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
    <title>Portfolio | St4nger Admin</title>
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
            width: 280px;
            height: 100vh;
            background: linear-gradient(180deg, var(--dark) 0%, #2d3748 100%);
            color: var(--white);
            display: flex;
            flex-direction: column;
            padding-top: 25px;
            z-index: 1000;
            box-shadow: 2px 0 15px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
        }

        .sidebar-header {
            padding: 0 25px 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .sidebar-header h2 {
            font-size: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 15px;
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
        .sidebar-logo {
            width: 70px;       /* bigger visual size */
    height: 70px;
    border-radius: 12px;
    object-fit: cover;
    transform: scale(1.3); /* visually enlarge */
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
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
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

        .stat-card.total {
            border-top-color: var(--primary);
        }

        .stat-card.published {
            border-top-color: var(--secondary);
        }

        .stat-card.featured {
            border-top-color: var(--accent);
        }

        .stat-card i {
            font-size: 32px;
            margin-bottom: 15px;
            padding: 20px;
            border-radius: 12px;
            transition: var(--transition);
        }

        .stat-card.total i {
            background: rgba(7, 90, 174, 0.1);
            color: var(--primary);
        }

        .stat-card.published i {
            background: rgba(2, 202, 2, 0.1);
            color: var(--secondary);
        }

        .stat-card.featured i {
            background: rgba(255, 107, 0, 0.1);
            color: var(--accent);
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

        /* Portfolio Content */
        .portfolio-content {
            display: grid;
            grid-template-columns: 1fr;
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

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--light-gray);
        }

        .card-header h3 {
            font-size: 22px;
            font-weight: 600;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .card-header h3 i {
            color: var(--primary);
        }

        .btn {
            background: var(--primary);
            color: var(--white);
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: 'Montserrat', sans-serif;
        }

        .btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .btn-success {
            background: var(--secondary);
        }

        .btn-success:hover {
            background: #029a02;
        }

        .btn-danger {
            background: var(--danger);
        }

        .btn-danger:hover {
            background: #c5303a;
        }

        /* Portfolio Grid */
        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
        }

        .portfolio-item {
            background: var(--white);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            border: 1px solid var(--light-gray);
        }

        .portfolio-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .portfolio-image {
            height: 200px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 48px;
            position: relative;
            overflow: hidden;
        }

        .portfolio-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .portfolio-content {
            padding: 20px;
        }

        .portfolio-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--dark);
        }

        .portfolio-description {
            font-size: 14px;
            color: var(--gray);
            margin-bottom: 15px;
            line-height: 1.5;
        }

        .portfolio-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            font-size: 13px;
        }

        .portfolio-status {
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 12px;
        }

        .status-published {
            background: rgba(40, 167, 69, 0.15);
            color: var(--success);
        }

        .status-draft {
            background: rgba(108, 117, 125, 0.15);
            color: var(--gray);
        }

        .portfolio-featured {
            color: var(--warning);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .portfolio-actions {
            display: flex;
            gap: 8px;
        }
			
        .portfolio-item {
    height: 100%;
    display: flex;
    flex-direction: column;
}

.portfolio-content {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.portfolio-description {
    min-height: 50px; /* adjust for consistent card height */
    overflow: hidden;
}

        .action-btn {
            padding: 8px 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 6px;
            font-family: 'Montserrat', sans-serif;
        }

        .action-btn.edit {
            background: rgba(7, 90, 174, 0.1);
            color: var(--primary);
            border: 1px solid rgba(7, 90, 174, 0.2);
        }

        .action-btn.delete {
            background: rgba(220, 53, 69, 0.1);
            color: var(--danger);
            border: 1px solid rgba(220, 53, 69, 0.2);
        }

        .action-btn:hover {
            transform: translateY(-2px);
        }

        .action-btn.edit:hover {
            background: var(--primary);
            color: var(--white);
        }

        .action-btn.delete:hover {
            background: var(--danger);
            color: var(--white);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--gray);
        }

        .empty-state i {
            font-size: 64px;
            margin-bottom: 20px;
            color: #e9ecef;
        }

        .empty-state h3 {
            font-size: 20px;
            margin-bottom: 10px;
            color: var(--gray);
        }

        /* Modal */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 2000;
            padding: 20px;
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background: var(--white);
            padding: 30px;
            border-radius: 12px;
            width: 500px;
            max-width: 90%;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            max-height: 90vh;
            overflow-y: auto;
            border-top: 4px solid var(--primary);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--light-gray);
        }

        .modal-header h3 {
            font-size: 22px;
            font-weight: 600;
            color: var(--dark);
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: var(--gray);
            transition: var(--transition);
            padding: 5px;
            border-radius: 50%;
        }

        .close-btn:hover {
            color: var(--danger);
            background: rgba(220, 53, 69, 0.1);
            transform: rotate(90deg);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--light-gray);
            border-radius: 8px;
            font-family: 'Montserrat', sans-serif;
            transition: var(--transition);
        }

        .form-control:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(7, 90, 174, 0.1);
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .form-check input {
            width: auto;
        }

        .submit-btn {
            background: var(--primary);
            color: var(--white);
            border: none;
            padding: 14px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            width: 100%;
            transition: var(--transition);
            font-family: 'Montserrat', sans-serif;
            font-size: 16px;
        }

        .submit-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        /* Service Categories */
        .category-badge {
            display: inline-block;
            padding: 4px 12px;
            background: var(--light);
            color: var(--dark);
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            margin-top: 8px;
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
            
            .portfolio-grid {
                grid-template-columns: 1fr;
            }
            
            .card-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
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
            
            .portfolio-actions {
                flex-direction: column;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .portfolio-grid {
            animation: fadeIn 0.6s ease-out;
        }

        /* File Upload Preview Styles */
.file-preview {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 10px;
}

.file-preview-item {
    position: relative;
    border: 1px solid var(--light-gray);
    border-radius: 8px;
    padding: 8px;
    background: var(--light);
    display: flex;
    align-items: center;
    gap: 8px;
    max-width: 200px;
}

.file-preview-item img {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border-radius: 4px;
}

.file-preview-info {
    flex: 1;
    min-width: 0;
}

.file-preview-name {
    font-size: 12px;
    font-weight: 500;
    color: var(--dark);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.file-preview-size {
    font-size: 10px;
    color: var(--gray);
}

.file-preview-remove {
    background: var(--danger);
    color: white;
    border: none;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 10px;
}

.upload-progress {
    width: 100%;
    height: 4px;
    background: var(--light-gray);
    border-radius: 2px;
    margin-top: 5px;
    overflow: hidden;
}

.upload-progress-bar {
    height: 100%;
    background: var(--primary);
    transition: width 0.3s ease;
}

/* Confirmation Overlay */
.confirm-box-overlay {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.5);
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

/* Confirmation Box */
.confirm-box {
    background: #fff;
    padding: 25px 30px;
    border-radius: 10px;
    max-width: 400px;
    text-align: center;
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
    animation: fadeIn 0.3s ease;
}

.confirm-box h3 {
    margin-bottom: 10px;
    color: #dc3545;
}

.confirm-box p {
    margin-bottom: 20px;
    font-size: 15px;
    color: #333;
}

.confirm-actions {
    display: flex;
    justify-content: space-evenly;
}

.confirm-actions button {
    border: none;
    padding: 10px 18px;
    border-radius: 6px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
}

#confirmYes {
    background-color: #dc3545;
    color: #fff;
}

#confirmYes:hover {
    background-color: #b02a37;
}

#confirmNo {
    background-color: #6c757d;
    color: #fff;
}

#confirmNo:hover {
    background-color: #5a6268;
}

/* Fade animation */
@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.9); }
    to { opacity: 1; transform: scale(1); }
}

    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>
                <div class="sidebar-logo-container">
                    <img src="../image/logo.png" alt="St4nger Logo" class="sidebar-logo">
                </div>
                <span><?php echo htmlspecialchars($settings['site_title']); ?> Portfolio</span>
            </h2>
        </div>
        
        <div class="sidebar-nav">
            <a href="../admin/home.php"><i class="fa-solid fa-gauge-high"></i> <span>Dashboard</span></a>
            <a href="../admin/message.php"><i class="fa-solid fa-envelope"></i> <span>Messages</span></a>
            <a href="../portfolio/port.php" class="active"><i class="fa-solid fa-briefcase"></i> <span>Portfolio</span></a>
            <a href="../analytic/analytic.php"><i class="fa-solid fa-chart-bar"></i> <span>Analytics</span></a>
            <a href="../settings/settings.php"><i class="fa-solid fa-gear"></i> <span>Settings</span></a>
        </div>
    </div>

    <div class="main">
        <div class="header">
            <h1>Portfolio Management <i class="fa-solid fa-briefcase" style="color: var(--primary);"></i></h1>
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

        <div class="stats-grid">
            <div class="stat-card total">
                <i class="fa-solid fa-folder-open"></i>
                <h4>Total Projects</h4>
                <div class="number"><?php echo $total_items; ?></div>
            </div>
            
            <div class="stat-card published">
                <i class="fa-solid fa-eye"></i>
                <h4>Published</h4>
                <div class="number"><?php echo $published_items; ?></div>
            </div>
            
            <div class="stat-card featured">
                <i class="fa-solid fa-star"></i>
                <h4>Featured</h4>
                <div class="number"><?php echo $featured_items; ?></div>
            </div>
        </div>

        <div class="portfolio-content">
            <div class="card">
                <div class="card-header">
                    <h3><i class="fa-solid fa-list"></i> Portfolio Projects</h3>
                    <button class="btn" id="addPortfolioBtn">
                        <i class="fa-solid fa-plus"></i> Add New Project
                    </button>
                </div>

                <?php if ($portfolio_result->num_rows > 0): ?>
                    <div class="portfolio-grid">
                        <?php while ($item = $portfolio_result->fetch_assoc()): ?>
                            <div class="portfolio-item">
                                <div class="portfolio-image">
                                    <?php 
                                    // Get featured image or first image
                                    $image_sql = "SELECT file_path FROM portfolio_files WHERE portfolio_id = ? AND file_type = 'image' ORDER BY is_featured DESC LIMIT 1";
                                    $image_stmt = $conn->prepare($image_sql);
                                    $image_stmt->bind_param("i", $item['id']);
                                    $image_stmt->execute();
                                    $image_result = $image_stmt->get_result();
                                    
                                    if ($image_result->num_rows > 0) {
                                        $image = $image_result->fetch_assoc();
                                        echo '<img src="' . htmlspecialchars($image['file_path']) . '" alt="' . htmlspecialchars($item['title']) . '">';
                                    } else {
                                        echo '<i class="fa-solid fa-image"></i>';
                                    }
                                    $image_stmt->close();
                                    ?>
                                </div>
                                <div class="portfolio-content">
                                    <h3 class="portfolio-title"><?php echo htmlspecialchars($item['title']); ?></h3>
                                   <?php 
$desc = htmlspecialchars($item['description']);
$shortDesc = strlen($desc) > 155 ? substr($desc, 0, 155) . '...' : $desc;
?>
<p class="portfolio-description"><?php echo $shortDesc; ?></p>

                                    
                                    <div class="category-badge">
                                        <?php echo htmlspecialchars(ucfirst(str_replace('-', ' ', $item['category']))); ?>
                                    </div>
                                    
                                    <div class="portfolio-meta">
                                        <span class="portfolio-status <?php echo $item['status'] == 'published' ? 'status-published' : 'status-draft'; ?>">
                                            <?php echo ucfirst($item['status']); ?>
                                        </span>
                                        <?php if ($item['featured']): ?>
                                            <span class="portfolio-featured">
                                                <i class="fa-solid fa-star"></i> Featured
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="portfolio-actions">
                                        <button class="action-btn edit" data-id="<?php echo $item['id']; ?>">
                                            <i class="fa-solid fa-edit"></i> Edit
                                        </button>
                                        <button class="action-btn delete" data-id="<?php echo $item['id']; ?>">
                                            <i class="fa-solid fa-trash"></i> Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fa-regular fa-folder-open"></i>
                        <h3>No Portfolio Projects Yet</h3>
                        <p>Showcase your amazing work by adding your first portfolio project.</p>
                        <button class="btn" id="addFirstItemBtn">
                            <i class="fa-solid fa-plus"></i> Add Your First Project
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Add Portfolio Modal -->
    <div id="portfolioModal" class="modal" style="display:none;">
        <div class="modal-content" style="width: 800px; max-width: 95%; max-height: 90vh; overflow-y: auto;">
            <div class="modal-header">
                <h3 id="modalTitle"><i class="fa-solid fa-briefcase"></i> Add Portfolio Project</h3>
                <button class="close-btn" id="closeModal">&times;</button>
            </div>
            
            <form id="portfolioForm" enctype="multipart/form-data" action="add_portfolio.php" method="POST">
                <input type="hidden" id="itemId" name="id">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <!-- Left Column -->
                    <div>
                        <div class="form-group">
                            <label for="title">Project Title *</label>
                            <input type="text" id="title" name="title" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Project Description *</label>
                            <textarea id="description" name="description" class="form-control" rows="4" required></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="category">Service Category *</label>
                            <select id="category" name="category" class="form-control" required>
                                <option value="">Select a service category</option>
                                <option value="web-development">Web Development</option>
                                <option value="application-development">Application Development</option>
                                <option value="software-development">Software Development</option>
                                <option value="it-services">IT & Computer Services</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="project_url">Live Project URL</label>
                            <input type="url" id="project_url" name="project_url" class="form-control">
                        </div>
                    </div>
                    
                    <!-- Right Column -->
                    <div>
                        <div class="form-group">
                            <label for="technologies">Technologies Used</label>
                            <input type="text" id="technologies" name="technologies" class="form-control">
                        </div>
                        
                        <div class="form-group">
                            <label for="client">Client/Company</label>
                            <input type="text" id="client" name="client" class="form-control">
                        </div>
                        
                        <div class="form-group">
                            <label for="completion_date">Project Completion Date</label>
                            <input type="date" id="completion_date" name="completion_date" class="form-control">
                        </div>
                        
                        <div class="form-check">
                            <input type="checkbox" id="featured" name="featured" value="1">
                            <label for="featured">Feature this project on homepage</label>
                        </div>
                        
                        <div class="form-check">
                            <input type="checkbox" id="status" name="status" value="published" checked>
                            <label for="status">Publish this project</label>
                        </div>
                    </div>
                </div>
                
                <!-- File Upload Section -->
                <div class="form-group" style="margin-top: 20px;">
                    <label for="project_images" style="font-weight: 600; margin-bottom: 15px; display: block;">
                        <i class="fa-solid fa-images"></i> Project Files
                    </label>
                    <input type="file" id="project_images" name="project_images[]" class="form-control" multiple accept="image/*,.doc,.docx,.pdf" style="padding: 8px;">
                    <small style="color: var(--gray); font-size: 12px; margin-top: 5px; display: block;">
                        <i class="fa-solid fa-info-circle"></i> Upload images and documents for this project
                    </small>
                    
                    <!-- File Preview -->
                    <div id="filePreview" style="margin-top: 10px;"></div>
                    
                    <!-- Featured Image Selection -->
                    <div id="featuredImageContainer" style="margin-top: 15px; display: none;">
                        <label for="featured_image">Select Featured Image *</label>
                        <select id="featured_image" name="featured_image" class="form-control" required>
                            <option value="">Select featured image</option>
                        </select>
                        <small style="color: var(--gray); font-size: 12px; margin-top: 5px; display: block;">
                            <i class="fa-solid fa-info-circle"></i> Choose which image to display as the main project image
                        </small>
                    </div>
                </div>
                
                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="submit" class="submit-btn" style="flex: 1;">
                        <i class="fa-solid fa-plus"></i> Add Project
                    </button>
                    <button type="button" class="btn btn-outline" onclick="closeAddModal()" style="flex: 0.5;">
                        <i class="fa-solid fa-times"></i> Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Portfolio Modal -->
    <div id="editPortfolioModal" class="modal" style="display:none;">
        <div class="modal-content" style="width: 800px; max-width: 95%; max-height: 90vh; overflow-y: auto;">
            <div class="modal-header">
                <h3><i class="fa-solid fa-edit"></i> Edit Portfolio Project</h3>
                <button class="close-btn" id="closeEditModal">&times;</button>
            </div>
            
            <!-- Project Preview Section -->
            <div id="projectPreview" style="padding: 20px; border-bottom: 2px solid var(--light-gray); margin-bottom: 20px;">
                <h4 style="color: var(--primary); margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-eye"></i> Current Project Preview
                </h4>
                <div id="previewContent">
                    <!-- Project preview will be loaded here -->
                </div>
            </div>
            
            <!-- Edit Form Section -->
            <form id="editPortfolioForm" enctype="multipart/form-data" action="update_portfolio.php" method="POST">
                <input type="hidden" id="editItemId" name="id">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <!-- Left Column -->
                    <div>
                        <div class="form-group">
                            <label for="editTitle">Project Title *</label>
                            <input type="text" id="editTitle" name="title" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="editDescription">Project Description *</label>
                            <textarea id="editDescription" name="description" class="form-control" rows="4" required></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="editCategory">Service Category *</label>
                            <select id="editCategory" name="category" class="form-control" required>
                                <option value="">Select a service category</option>
                                <option value="web-development">Web Development</option>
                                <option value="application-development">Application Development</option>
                                <option value="software-development">Software Development</option>
                                <option value="it-services">IT & Computer Services</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="editProjectUrl">Live Project URL</label>
                            <input type="url" id="editProjectUrl" name="project_url" class="form-control">
                        </div>
                    </div>
                    
                    <!-- Right Column -->
                    <div>
                        <div class="form-group">
                            <label for="editTechnologies">Technologies Used</label>
                            <input type="text" id="editTechnologies" name="technologies" class="form-control">
                        </div>
                        
                        <div class="form-group">
                            <label for="editClient">Client/Company</label>
                            <input type="text" id="editClient" name="client" class="form-control">
                        </div>
                        
                        <div class="form-group">
                            <label for="editCompletionDate">Project Completion Date</label>
                            <input type="date" id="editCompletionDate" name="completion_date" class="form-control">
                        </div>
                        
                        <div class="form-check">
                            <input type="checkbox" id="editFeatured" name="featured" value="1">
                            <label for="editFeatured">Feature this project on homepage</label>
                        </div>
                        
                        <div class="form-check">
                            <input type="checkbox" id="editStatus" name="status" value="published">
                            <label for="editStatus">Publish this project</label>
                        </div>
                    </div>
                </div>
                
                <!-- File Management Section -->
                <div class="form-group" style="margin-top: 20px;">
                    <label style="font-weight: 600; margin-bottom: 15px; display: block;">
                        <i class="fa-solid fa-images"></i> Project Files Management
                    </label>
                    
                    <!-- Existing Files -->
                    <div id="existingFiles" style="margin-bottom: 20px;">
                        <h5 style="color: var(--primary-dark); margin-bottom: 10px;">Current Files:</h5>
                        <div id="filesList" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px;">
                            <!-- Existing files will be listed here -->
                        </div>
                    </div>
                    
                    <!-- Add New Files -->
                    <div>
                        <h5 style="color: var(--primary-dark); margin-bottom: 10px;">Add New Files:</h5>
                        <input type="file" id="editProjectImages" name="project_images[]" class="form-control" multiple accept="image/*,.doc,.docx,.pdf" style="padding: 8px;">
                        <small style="color: var(--gray); font-size: 12px; margin-top: 5px; display: block;">
                            <i class="fa-solid fa-info-circle"></i> Add new images or documents to this project
                        </small>
                        <div id="editFilePreview" style="margin-top: 10px;"></div>
                    </div>
                </div>
                
                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="submit" class="submit-btn" id="editSubmitBtn" style="flex: 1;">
                        <i class="fa-solid fa-save"></i> Update Project
                    </button>
                    <button type="button" class="btn btn-outline" id="cancelEditBtn" style="flex: 0.5;">
                        <i class="fa-solid fa-times"></i> Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
<!-- Custom Confirm Box -->
<div class="confirm-box-overlay" id="confirmBox">
    <div class="confirm-box">
        <h3><i class="fa-solid fa-triangle-exclamation"></i> Confirm Delete</h3>
        <p id="confirmMessage"></p>
        <div class="confirm-actions">
            <button id="confirmYes">Yes, Delete</button>
            <button id="confirmNo">Cancel</button>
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
    if (dropdown && !dropdown.contains(e.target)) {
        document.getElementById('dropdownMenu').style.display = 'none';
    }
});

// Function to open Add Portfolio Modal
function openAddModal() {
    // Get elements inside the function to ensure they exist
    const portfolioModal = document.getElementById('portfolioModal');
    const portfolioForm = document.getElementById('portfolioForm');
    
    if (!portfolioModal || !portfolioForm) {
        console.error('Modal elements not found!');
        return;
    }
    
    // Reset form
    portfolioForm.reset();
    document.getElementById('itemId').value = '';
    document.getElementById('modalTitle').innerHTML = '<i class="fa-solid fa-briefcase"></i> Add Portfolio Project';
    document.getElementById('filePreview').innerHTML = '';
    document.getElementById('featuredImageContainer').style.display = 'none';
    
    portfolioModal.style.display = 'flex';
    
    // Initialize file upload if function exists
    if (typeof initializeFileUpload === 'function') {
        initializeFileUpload();
    }
}

// Function to close Add Portfolio Modal
function closeAddModal() {
    const portfolioModal = document.getElementById('portfolioModal');
    if (portfolioModal) {
        portfolioModal.style.display = 'none';
    }
}

// Add event listeners to buttons
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded - initializing portfolio management');
    
    // Define modal elements here, after DOM is loaded
    const portfolioModal = document.getElementById('portfolioModal');
    const editPortfolioModal = document.getElementById('editPortfolioModal');
    const portfolioForm = document.getElementById('portfolioForm');
    const editPortfolioForm = document.getElementById('editPortfolioForm');
    
    console.log('Modal elements found:', {
        portfolioModal: !!portfolioModal,
        editPortfolioModal: !!editPortfolioModal,
        portfolioForm: !!portfolioForm,
        editPortfolioForm: !!editPortfolioForm
    });

    // Add New Project button
    const addBtn = document.getElementById('addPortfolioBtn');
    if (addBtn) {
        addBtn.addEventListener('click', openAddModal);
        console.log('Add Portfolio button event listener attached');
    } else {
        console.error('Add Portfolio Button not found!');
    }
    
    // Add First Item button (in empty state)
    const addFirstItemBtn = document.getElementById('addFirstItemBtn');
    if (addFirstItemBtn) {
        addFirstItemBtn.addEventListener('click', openAddModal);
        console.log('Add First Item button event listener attached');
    }

    // Close modals - add null checks
    const closeModalBtn = document.getElementById('closeModal');
    if (closeModalBtn && portfolioModal) {
        closeModalBtn.addEventListener('click', () => {
            portfolioModal.style.display = 'none';
        });
    }

    const closeEditModalBtn = document.getElementById('closeEditModal');
    if (closeEditModalBtn && editPortfolioModal) {
        closeEditModalBtn.addEventListener('click', () => {
            editPortfolioModal.style.display = 'none';
        });
    }

    const cancelEditBtn = document.getElementById('cancelEditBtn');
    if (cancelEditBtn && editPortfolioModal) {
        cancelEditBtn.addEventListener('click', () => {
            editPortfolioModal.style.display = 'none';
        });
    }

    // Close modals when clicking outside
    window.addEventListener('click', (e) => {
        if (portfolioModal && e.target === portfolioModal) {
            portfolioModal.style.display = 'none';
        }
        if (editPortfolioModal && e.target === editPortfolioModal) {
            editPortfolioModal.style.display = 'none';
        }
    });

    // Edit buttons
    document.querySelectorAll('.action-btn.edit').forEach(btn => {
        btn.addEventListener('click', function() {
            const itemId = this.getAttribute('data-id');
            openEditModal(itemId);
        });
    });

    // Custom confirmation + delete logic
    document.querySelectorAll('.action-btn.delete').forEach(btn => {
        btn.addEventListener('click', function() {
            const itemId = this.getAttribute('data-id');
            const projectTitle = this.closest('.portfolio-item').querySelector('.portfolio-title').textContent;

            // Create custom confirmation box
            showConfirmBox(
                `Are you sure you want to delete "<b>${projectTitle}</b>"? This action cannot be undone.`,
                () => performDelete(this, itemId) // Confirm
            );
        });
    });

    // Handle Add Portfolio Form Submission
    if (portfolioForm) {
        portfolioForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = this.querySelector('.submit-btn');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Adding Project...';
            submitBtn.disabled = true;
            
            // Clear previous error messages
            clearFormErrors();
            
            const formData = new FormData(this);
            
            // Validate form before submission
            const validationResult = validatePortfolioForm(formData);
            if (!validationResult.isValid) {
                showNotification('Please fix the errors below before submitting.', 'error');
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                return;
            }
            
            // Show upload progress
            const progressBar = createProgressBar();
            this.appendChild(progressBar);
            
            // Add timeout handling
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 30000); // 30 second timeout
            
            // Simulate progress for better UX
            simulateProgress(progressBar);
            
            fetch('add_portfolio.php', {
                method: 'POST',
                body: formData,
                signal: controller.signal
            })
            .then(response => {
                clearTimeout(timeoutId);
                
                // Check if response is JSON
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    throw new Error('Server returned non-JSON response. Please check the server configuration.');
                }
                
                if (!response.ok) {
                    // Handle different HTTP status codes
                    if (response.status === 413) {
                        throw new Error('File size too large. Please upload files smaller than 10MB.');
                    } else if (response.status === 415) {
                        throw new Error('Unsupported file type. Please upload images (JPEG, PNG, GIF, WebP) or documents (PDF, DOC, DOCX) only.');
                    } else if (response.status === 500) {
                        throw new Error('Server error. Please try again later or contact administrator.');
                    } else if (response.status === 404) {
                        throw new Error('Server endpoint not found. Please check the file path.');
                    } else {
                        throw new Error(`Server error (HTTP ${response.status}). Please try again.`);
                    }
                }
                
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    updateProgressBar(progressBar, 100);
                    showNotification(data.message || 'Project added successfully!', 'success');
                    
                    // Close modal after short delay to show success
                    setTimeout(() => {
                        portfolioModal.style.display = 'none';
                        // Reload the page to show the new project
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    }, 1500);
                    
                } else {
                    // Handle server-side validation errors
                    handleFormErrors(data);
                    showNotification(data.message || 'Please fix the errors below.', 'error');
                    resetButtonState(submitBtn, originalText);
                    progressBar.remove();
                }
            })
            .catch(error => {
                clearTimeout(timeoutId);
                console.error('Portfolio Submission Error:', error);
                
                let errorMessage = 'An error occurred while adding the project.';
                let errorType = 'error';
                
                if (error.name === 'AbortError') {
                    errorMessage = 'Request timeout. The server took too long to respond. Please try again.';
                } else if (error.message.includes('File size')) {
                    errorMessage = error.message;
                } else if (error.message.includes('Unsupported file type')) {
                    errorMessage = error.message;
                } else if (error.message.includes('Server error')) {
                    errorMessage = error.message;
                } else if (error.message.includes('non-JSON')) {
                    errorMessage = 'Server configuration error. Please contact administrator.';
                } else if (error.message.includes('NetworkError') || error.message.includes('Failed to fetch')) {
                    errorMessage = 'Network connection failed. Please check your internet connection and try again.';
                    errorType = 'warning';
                } else if (error.message.includes('endpoint not found')) {
                    errorMessage = error.message;
                }
                
                showNotification(errorMessage, errorType);
                resetButtonState(submitBtn, originalText);
                if (progressBar) progressBar.remove();
            });
        });
    }

    // Handle edit form submission
    if (editPortfolioForm) {
        editPortfolioForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            const submitBtn = document.getElementById('editSubmitBtn');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Updating...';
            submitBtn.disabled = true;
            
            const formData = new FormData(editPortfolioForm);
            
            // Show upload progress
            const progressBar = document.createElement('div');
            progressBar.className = 'upload-progress';
            const progressInner = document.createElement('div');
            progressInner.className = 'upload-progress-bar';
            progressInner.style.width = '0%';
            progressBar.appendChild(progressInner);
            editPortfolioForm.appendChild(progressBar);
            
            fetch('update_portfolio.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(data.message, 'success');
                    editPortfolioModal.style.display = 'none';
                    // Reload the page to show updated content
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    showNotification(data.message, 'error');
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                    progressBar.remove();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('An error occurred while updating the project.', 'error');
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                progressBar.remove();
            });
        });
    }

    // File upload preview for edit form
    const editProjectImages = document.getElementById('editProjectImages');
    if (editProjectImages) {
        editProjectImages.addEventListener('change', function(e) {
            const preview = document.getElementById('editFilePreview');
            preview.innerHTML = '';
            
            Array.from(e.target.files).forEach(file => {
                const fileElement = document.createElement('div');
                fileElement.style.cssText = 'display: flex; align-items: center; gap: 10px; padding: 8px; background: var(--light); border-radius: 6px; margin-bottom: 5px;';
                
                const isImage = file.type.startsWith('image/');
                const fileName = file.name;
                const fileSize = (file.size / 1024 / 1024).toFixed(2);
                
                fileElement.innerHTML = `
                    <i class="fa-solid fa-${isImage ? 'image' : 'file'}" 
                       style="color: ${isImage ? 'var(--primary)' : 'var(--success)'};"></i>
                    <div style="flex: 1;">
                        <div style="font-weight: 500; font-size: 14px;">${fileName}</div>
                        <div style="font-size: 12px; color: var(--gray);">${fileSize} MB</div>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" 
                            style="background: var(--danger); color: white; border: none; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                        <i class="fa-solid fa-times" style="font-size: 12px;"></i>
                    </button>
                `;
                
                preview.appendChild(fileElement);
            });
        });
    }

    // Initialize file upload
    initializeFileUpload();
});

// Perform actual delete
function performDelete(deleteBtn, itemId) {
    deleteBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Deleting...';
    deleteBtn.disabled = true;

    fetch('delete_portfolio.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + itemId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            deleteBtn.closest('.portfolio-item').remove();

            if (document.querySelectorAll('.portfolio-item').length === 0) {
                setTimeout(() => window.location.reload(), 1000);
            }
        } else {
            showNotification(data.message, 'error');
            resetButton(deleteBtn);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred while deleting the project.', 'error');
        resetButton(deleteBtn);
    });
}

function resetButton(btn) {
    btn.innerHTML = '<i class="fa-solid fa-trash"></i> Delete';
    btn.disabled = false;
}

// Enhanced validation function
function validatePortfolioForm(formData) {
    const result = {
        isValid: true,
        errors: []
    };
    
    // Required field validation
    const title = formData.get('title')?.toString().trim() || '';
    const description = formData.get('description')?.toString().trim() || '';
    const category = formData.get('category')?.toString().trim() || '';
    const projectImages = document.getElementById('project_images').files;
    const featuredImage = formData.get('featured_image')?.toString().trim() || '';
    
    // Title validation
    if (!title) {
        showFieldError('title', 'Project title is required.');
        result.isValid = false;
        result.errors.push('Title is required');
    } else if (title.length < 2) {
        showFieldError('title', 'Project title must be at least 2 characters long.');
        result.isValid = false;
        result.errors.push('Title too short');
    } else if (title.length > 200) {
        showFieldError('title', 'Project title cannot exceed 200 characters.');
        result.isValid = false;
        result.errors.push('Title too long');
    }
    
    // Description validation
    if (!description) {
        showFieldError('description', 'Project description is required.');
        result.isValid = false;
        result.errors.push('Description is required');
    } else if (description.length < 10) {
        showFieldError('description', 'Project description must be at least 10 characters long.');
        result.isValid = false;
        result.errors.push('Description too short');
    } else if (description.length > 2000) {
        showFieldError('description', 'Project description cannot exceed 2000 characters.');
        result.isValid = false;
        result.errors.push('Description too long');
    }
    
    // Category validation
    if (!category) {
        showFieldError('category', 'Please select a service category.');
        result.isValid = false;
        result.errors.push('Category is required');
    }
    
    // File validation
    const maxSize = 10 * 1024 * 1024; // 10MB
    const allowedImageTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    const allowedDocTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
    const allowedTypes = [...allowedImageTypes, ...allowedDocTypes];
    
    if (projectImages.length > 0) {
        // Check total files count
        if (projectImages.length > 20) {
            showFieldError('project_images', 'Maximum 20 files allowed per project.');
            result.isValid = false;
            result.errors.push('Too many files');
        }
        
        // Check individual files
        let totalSize = 0;
        let hasImage = false;
        
        for (let file of projectImages) {
            totalSize += file.size;
            
            if (file.size > maxSize) {
                showFieldError('project_images', `File "${file.name}" is too large (${(file.size/1024/1024).toFixed(1)}MB). Maximum size is 10MB.`);
                result.isValid = false;
                result.errors.push('File too large');
                break;
            }
            
            if (!allowedTypes.includes(file.type)) {
                const fileExtension = file.name.split('.').pop().toLowerCase();
                showFieldError('project_images', `File "${file.name}" (${fileExtension}) is not supported. Please upload images or PDF/DOC files.`);
                result.isValid = false;
                result.errors.push('Invalid file type');
                break;
            }
            
            if (allowedImageTypes.includes(file.type)) {
                hasImage = true;
            }
        }
        
        // Check total size
        if (totalSize > 50 * 1024 * 1024) { // 50MB total
            showFieldError('project_images', `Total files size (${(totalSize/1024/1024).toFixed(1)}MB) exceeds maximum limit of 50MB.`);
            result.isValid = false;
            result.errors.push('Total size too large');
        }
        
        // Check if at least one image is uploaded
        if (!hasImage) {
            showFieldError('project_images', 'At least one image file is required for the project.');
            result.isValid = false;
            result.errors.push('No image files');
        }
        
        // Featured image validation
        if (hasImage && !featuredImage) {
            showFieldError('featured_image', 'Please select a featured image for the project.');
            result.isValid = false;
            result.errors.push('Featured image required');
        }
    } else {
        showFieldError('project_images', 'Please upload at least one project file.');
        result.isValid = false;
        result.errors.push('No files uploaded');
    }
    
    // URL validation
    const projectUrl = formData.get('project_url')?.toString().trim();
    if (projectUrl && !isValidUrl(projectUrl)) {
        showFieldError('project_url', 'Please enter a valid URL (e.g., https://example.com).');
        result.isValid = false;
        result.errors.push('Invalid URL');
    }
    
    // Technologies validation
    const technologies = formData.get('technologies')?.toString().trim();
    if (technologies && technologies.length > 500) {
        showFieldError('technologies', 'Technologies field cannot exceed 500 characters.');
        result.isValid = false;
        result.errors.push('Technologies too long');
    }
    
    // Client validation
    const client = formData.get('client')?.toString().trim();
    if (client && client.length > 100) {
        showFieldError('client', 'Client/Company name cannot exceed 100 characters.');
        result.isValid = false;
        result.errors.push('Client name too long');
    }
    
    // Date validation
    const completionDate = formData.get('completion_date');
    if (completionDate) {
        const inputDate = new Date(completionDate);
        const today = new Date();
        if (inputDate > today) {
            showFieldError('completion_date', 'Completion date cannot be in the future.');
            result.isValid = false;
            result.errors.push('Invalid completion date');
        }
    }
    
    return result;
}

// Enhanced error handling functions
function handleFormErrors(data) {
    if (data.errors) {
        // Handle field-specific errors
        for (const [field, error] of Object.entries(data.errors)) {
            showFieldError(field, error);
        }
    } else if (data.message) {
        // Show general error message
        const generalError = document.getElementById('generalFormError');
        if (!generalError) {
            const errorDiv = document.createElement('div');
            errorDiv.id = 'generalFormError';
            errorDiv.className = 'general-form-error';
            errorDiv.textContent = data.message;
            document.getElementById('portfolioForm').prepend(errorDiv);
        } else {
            generalError.textContent = data.message;
        }
    }
}

function showFieldError(fieldName, message) {
    let field;
    
    // Handle different field naming conventions
    if (fieldName === 'project_images[]') {
        field = document.getElementById('project_images');
    } else {
        field = document.getElementById(fieldName);
    }
    
    if (field) {
        // Add error class to field and its parent
        field.classList.add('error');
        const formGroup = field.closest('.form-group');
        if (formGroup) {
            formGroup.classList.add('has-error');
        }
        
        // Create or update error message
        let errorElement = field.parentNode.querySelector('.field-error');
        if (!errorElement) {
            errorElement = document.createElement('div');
            errorElement.className = 'field-error';
            field.parentNode.appendChild(errorElement);
        }
        errorElement.textContent = message;
        errorElement.style.display = 'block';
    } else {
        // If field not found, show as general notification
        console.warn(`Field '${fieldName}' not found for error:`, message);
        showNotification(`${fieldName}: ${message}`, 'error');
    }
}

function clearFormErrors() {
    // Remove error classes
    document.querySelectorAll('.form-control.error').forEach(field => {
        field.classList.remove('error');
    });
    
    document.querySelectorAll('.form-group.has-error').forEach(group => {
        group.classList.remove('has-error');
    });
    
    // Remove error messages
    document.querySelectorAll('.field-error').forEach(error => {
        error.remove();
    });
    
    // Remove general form error
    const generalError = document.getElementById('generalFormError');
    if (generalError) {
        generalError.remove();
    }
}

function isValidUrl(string) {
    try {
        const url = new URL(string);
        return url.protocol === 'http:' || url.protocol === 'https:';
    } catch (_) {
        return false;
    }
}

function createProgressBar() {
    const progressBar = document.createElement('div');
    progressBar.className = 'upload-progress';
    progressBar.style.cssText = `
        margin: 20px 0;
        background: var(--light-gray);
        border-radius: 10px;
        overflow: hidden;
        height: 8px;
        position: relative;
    `;
    
    const progressInner = document.createElement('div');
    progressInner.className = 'upload-progress-bar';
    progressInner.style.cssText = `
        height: 100%;
        background: linear-gradient(90deg, var(--primary), var(--secondary));
        width: 0%;
        transition: width 0.4s ease;
        border-radius: 10px;
    `;
    
    const progressText = document.createElement('div');
    progressText.className = 'upload-progress-text';
    progressText.style.cssText = `
        position: absolute;
        top: -25px;
        left: 0;
        right: 0;
        text-align: center;
        font-size: 12px;
        color: var(--gray);
        font-weight: 500;
    `;
    progressText.textContent = 'Preparing upload...';
    
    progressBar.appendChild(progressInner);
    progressBar.appendChild(progressText);
    return progressBar;
}

function updateProgressBar(progressBar, percentage) {
    const progressInner = progressBar.querySelector('.upload-progress-bar');
    const progressText = progressBar.querySelector('.upload-progress-text');
    
    if (progressInner) {
        progressInner.style.width = percentage + '%';
    }
    
    if (progressText) {
        if (percentage < 100) {
            progressText.textContent = `Uploading... ${percentage}%`;
        } else {
            progressText.textContent = 'Processing...';
        }
    }
}

function simulateProgress(progressBar) {
    let progress = 0;
    const interval = setInterval(() => {
        progress += Math.random() * 10;
        if (progress > 90) {
            clearInterval(interval);
        } else {
            updateProgressBar(progressBar, Math.min(progress, 90));
        }
    }, 200);
}

function resetButtonState(button, originalText) {
    button.innerHTML = originalText;
    button.disabled = false;
}

// Add enhanced CSS for error states and progress
const enhancedStyles = document.createElement('style');
enhancedStyles.textContent = `
    .form-control.error {
        border-color: var(--danger) !important;
        box-shadow: 0 0 0 2px rgba(220, 53, 69, 0.1) !important;
        background-color: rgba(220, 53, 69, 0.02);
    }
    
    .form-group.has-error {
        position: relative;
    }
    
    .form-group.has-error::before {
        content: '⚠';
        position: absolute;
        right: 12px;
        top: 38px;
        color: var(--danger);
        font-size: 14px;
        z-index: 2;
    }
    
    .field-error {
        color: var(--danger);
        font-size: 12px;
        margin-top: 6px;
        padding: 8px 12px;
        background: rgba(220, 53, 69, 0.08);
        border-radius: 6px;
        border-left: 3px solid var(--danger);
        display: none;
        font-weight: 500;
    }
    
    .general-form-error {
        background: rgba(220, 53, 69, 0.1);
        color: var(--danger);
        padding: 12px 16px;
        border-radius: 8px;
        border-left: 4px solid var(--danger);
        margin-bottom: 20px;
        font-weight: 500;
    }
    
    .upload-progress {
        margin: 20px 0;
        background: var(--light-gray);
        border-radius: 10px;
        overflow: hidden;
        height: 8px;
        position: relative;
    }
    
    .upload-progress-bar {
        height: 100%;
        background: linear-gradient(90deg, var(--primary), var(--secondary));
        width: 0%;
        transition: width 0.4s ease;
        border-radius: 10px;
    }
    
    .upload-progress-text {
        position: absolute;
        top: -25px;
        left: 0;
        right: 0;
        text-align: center;
        font-size: 12px;
        color: var(--gray);
        font-weight: 500;
    }
    
    /* Success state for valid fields */
    .form-control:valid:not(:placeholder-shown) {
        border-color: var(--success);
        background-color: rgba(40, 167, 69, 0.02);
    }
    
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;
document.head.appendChild(enhancedStyles);

// Edit portfolio item - Open Edit Modal
function openEditModal(itemId) {
    // Show loading state
    document.getElementById('previewContent').innerHTML = `
        <div style="text-align: center; padding: 40px;">
            <i class="fa-solid fa-spinner fa-spin" style="font-size: 32px; color: var(--primary); margin-bottom: 15px;"></i>
            <p>Loading project details...</p>
        </div>
    `;
    
    document.getElementById('filesList').innerHTML = `
        <div style="text-align: center; padding: 20px; color: var(--gray);">
            <i class="fa-solid fa-spinner fa-spin"></i> Loading files...
        </div>
    `;
    
    const editPortfolioModal = document.getElementById('editPortfolioModal');
    if (editPortfolioModal) {
        editPortfolioModal.style.display = 'flex';
    }
    
    // Fetch item data
    fetch('get_portfolio_item.php?id=' + itemId)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                displayProjectPreview(data.item);
                populateEditForm(data.item);
                displayExistingFiles(data.item.files || []);
            } else {
                showNotification(data.message || 'Error loading project data', 'error');
                const editPortfolioModal = document.getElementById('editPortfolioModal');
                if (editPortfolioModal) {
                    editPortfolioModal.style.display = 'none';
                }
            }
        })
        .catch(error => {
            console.error('Error fetching item data:', error);
            showNotification('Error loading project data. Please check if get_portfolio_item.php exists.', 'error');
            const editPortfolioModal = document.getElementById('editPortfolioModal');
            if (editPortfolioModal) {
                editPortfolioModal.style.display = 'none';
            }
        });
}

function displayProjectPreview(project) {
    const previewContent = document.getElementById('previewContent');
    
    const featuredImage = project.featured_image || '../image/portfolio-placeholder.jpg';
    const categoryName = project.category ? project.category.replace(/-/g, ' ').toUpperCase() : 'N/A';
    
    previewContent.innerHTML = `
        <div style="display: grid; grid-template-columns: 150px 1fr; gap: 20px; align-items: start;">
            <div style="text-align: center;">
                <img src="${featuredImage}" 
                     alt="${project.title}" 
                     style="width: 100%; height: 120px; object-fit: cover; border-radius: 8px; background: var(--light);"
                     onerror="this.src='../image/portfolio-placeholder.jpg'">
                ${project.featured ? `
                <div style="margin-top: 8px;">
                    <span style="background: var(--warning); color: var(--dark); padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 600;">
                        <i class="fa-solid fa-star"></i> Featured
                    </span>
                </div>
                ` : ''}
            </div>
            <div>
                <h5 style="color: var(--dark); margin-bottom: 8px; font-size: 18px;">${project.title}</h5>
                <p style="color: var(--gray); margin-bottom: 10px; font-size: 14px; line-height: 1.4;">
                    ${project.description.substring(0, 150)}${project.description.length > 150 ? '...' : ''}
                </p>
                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <span style="background: var(--primary); color: white; padding: 4px 12px; border-radius: 15px; font-size: 12px;">
                        ${categoryName}
                    </span>
                    ${project.client ? `
                    <span style="background: var(--success); color: white; padding: 4px 12px; border-radius: 15px; font-size: 12px;">
                        <i class="fa-solid fa-building"></i> ${project.client}
                    </span>
                    ` : ''}
                    ${project.completion_date ? `
                    <span style="background: var(--info); color: white; padding: 4px 12px; border-radius: 15px; font-size: 12px;">
                        <i class="fa-solid fa-calendar"></i> ${new Date(project.completion_date).toLocaleDateString()}
                    </span>
                    ` : ''}
                </div>
            </div>
        </div>
    `;
}

function populateEditForm(project) {
    document.getElementById('editItemId').value = project.id;
    document.getElementById('editTitle').value = project.title;
    document.getElementById('editDescription').value = project.description;
    document.getElementById('editCategory').value = project.category;
    document.getElementById('editProjectUrl').value = project.project_url || '';
    document.getElementById('editTechnologies').value = project.technologies || '';
    document.getElementById('editClient').value = project.client || '';
    document.getElementById('editCompletionDate').value = project.completion_date || '';
    document.getElementById('editFeatured').checked = project.featured == 1;
    document.getElementById('editStatus').checked = project.status === 'published';
}

function displayExistingFiles(files) {
    const filesList = document.getElementById('filesList');
    
    if (files.length === 0) {
        filesList.innerHTML = `
            <div style="text-align: center; padding: 20px; color: var(--gray); grid-column: 1 / -1;">
                <i class="fa-solid fa-folder-open" style="font-size: 32px; margin-bottom: 10px; opacity: 0.5;"></i>
                <p>No files uploaded yet</p>
            </div>
        `;
        return;
    }
    
    filesList.innerHTML = files.map(file => {
        const isImage = file.file_type === 'image';
        const isFeatured = file.is_featured == 1;
        const fileExtension = file.file_name.split('.').pop().toLowerCase();
        const isWordDoc = ['doc', 'docx'].includes(fileExtension);
        
        return `
            <div style="border: 1px solid var(--light-gray); border-radius: 8px; padding: 12px; text-align: center; position: relative;">
                ${isImage ? `
                <img src="${file.file_path}" 
                     alt="${file.file_name}" 
                     style="width: 100%; height: 80px; object-fit: cover; border-radius: 4px; margin-bottom: 8px;"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='block'">
                <div style="display: none; width: 100%; height: 80px; background: var(--light-gray); border-radius: 4px; display: flex; align-items: center; justify-content: center; margin-bottom: 8px;">
                    <i class="fa-solid fa-image" style="font-size: 24px; color: var(--gray);"></i>
                </div>
                ` : `
                <div style="width: 100%; height: 80px; background: var(--light-gray); border-radius: 4px; display: flex; align-items: center; justify-content: center; margin-bottom: 8px;">
                    <i class="fa-solid fa-file-${isWordDoc ? 'word' : 'pdf'}" 
                       style="font-size: 32px; color: ${isWordDoc ? '#2b579a' : '#f40f02'};"></i>
                </div>
                `}
                
                <div style="font-size: 12px; font-weight: 500; margin-bottom: 8px; word-break: break-word;">
                    ${file.file_name}
                </div>
                
                ${isFeatured ? `
                <div style="position: absolute; top: 8px; right: 8px; background: var(--success); color: white; padding: 2px 6px; border-radius: 10px; font-size: 10px;">
                    <i class="fa-solid fa-star"></i> Featured
                </div>
                ` : ''}
                
                <button type="button" 
                        class="btn btn-danger" 
                        style="padding: 4px 8px; font-size: 11px; width: 100%;"
                        onclick="deleteFile(${file.id}, ${document.getElementById('editItemId').value})">
                    <i class="fa-solid fa-trash"></i> Remove
                </button>
            </div>
        `;
    }).join('');
}

// Delete file with custom confirmation popup
function deleteFile(fileId, projectId) {
    showConfirmBox(
        'Are you sure you want to delete this file? This action cannot be undone.',
        () => performFileDelete(fileId, projectId)
    );
}

// Actual deletion logic
function performFileDelete(fileId, projectId) {
    fetch('delete_portfolio_file.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            file_id: fileId,
            project_id: projectId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('File deleted successfully', 'success');
            // Refresh file list
            openEditModal(projectId);
        } else {
            showNotification('Error deleting file: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error deleting file:', error);
        showNotification('Error deleting file', 'error');
    });
}

// Notification function
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 8px;
        color: white;
        font-weight: 500;
        z-index: 10000;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        animation: slideIn 0.3s ease-out;
    `;
    
    if (type === 'success') {
        notification.style.background = 'var(--success)';
    } else if (type === 'error') {
        notification.style.background = 'var(--danger)';
    } else {
        notification.style.background = 'var(--primary)';
    }
    
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease-in';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, 3000);
}

// File upload functionality
function initializeFileUpload() {
    const projectImagesInput = document.getElementById('project_images');
    const filePreview = document.getElementById('filePreview');
    const featuredImageSelect = document.getElementById('featured_image');
    const featuredImageContainer = document.getElementById('featuredImageContainer');

    if (!projectImagesInput || !filePreview) return;

    // Handle file selection
    projectImagesInput.addEventListener('change', function(e) {
        const files = e.target.files;
        filePreview.innerHTML = '';
        if (featuredImageSelect) {
            featuredImageSelect.innerHTML = '<option value="">Select featured image</option>';
        }
        
        if (files.length > 0) {
            if (featuredImageContainer) {
                featuredImageContainer.style.display = 'block';
            }
            
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                const fileItem = createFilePreview(file, i);
                filePreview.appendChild(fileItem);
                
                // Add to featured image dropdown
                if (file.type.startsWith('image/') && featuredImageSelect) {
                    const option = document.createElement('option');
                    option.value = i;
                    option.textContent = file.name;
                    featuredImageSelect.appendChild(option);
                }
            }
        } else {
            if (featuredImageContainer) {
                featuredImageContainer.style.display = 'none';
            }
        }
    });

    function createFilePreview(file, index) {
        const item = document.createElement('div');
        item.className = 'file-preview-item';
        
        if (file.type.startsWith('image/')) {
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            item.appendChild(img);
        } else {
            const icon = document.createElement('i');
            if (file.type.includes('word') || file.name.endsWith('.doc') || file.name.endsWith('.docx')) {
                icon.className = 'fa-solid fa-file-word';
                icon.style.color = '#2b579a';
                icon.style.fontSize = '24px';
            } else if (file.type.includes('pdf') || file.name.endsWith('.pdf')) {
                icon.className = 'fa-solid fa-file-pdf';
                icon.style.color = '#f40f02';
                icon.style.fontSize = '24px';
            } else {
                icon.className = 'fa-solid fa-file';
                icon.style.color = '#6c757d';
                icon.style.fontSize = '24px';
            }
            item.appendChild(icon);
        }
        
        const info = document.createElement('div');
        info.className = 'file-preview-info';
        
        const name = document.createElement('div');
        name.className = 'file-preview-name';
        name.textContent = file.name;
        info.appendChild(name);
        
        const size = document.createElement('div');
        size.className = 'file-preview-size';
        size.textContent = formatFileSize(file.size);
        info.appendChild(size);
        
        item.appendChild(info);
        
        const removeBtn = document.createElement('button');
        removeBtn.className = 'file-preview-remove';
        removeBtn.innerHTML = '<i class="fa-solid fa-times"></i>';
        removeBtn.onclick = function() {
            item.remove();
            updateFeaturedImageOptions();
        };
        
        item.appendChild(removeBtn);
        return item;
    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    function updateFeaturedImageOptions() {
        if (!featuredImageSelect || !projectImagesInput) return;
        
        featuredImageSelect.innerHTML = '<option value="">Select featured image</option>';
        const imageFiles = Array.from(projectImagesInput.files).filter(file => 
            file.type.startsWith('image/')
        );
        
        imageFiles.forEach((file, index) => {
            const option = document.createElement('option');
            option.value = index;
            option.textContent = file.name;
            featuredImageSelect.appendChild(option);
        });
        
        if (featuredImageContainer) {
            featuredImageContainer.style.display = imageFiles.length > 0 ? 'block' : 'none';
        }
    }
}

function showConfirmBox(message, onConfirm) {
    const overlay = document.getElementById('confirmBox');
    const msg = document.getElementById('confirmMessage');
    const yesBtn = document.getElementById('confirmYes');
    const noBtn = document.getElementById('confirmNo');

    msg.innerHTML = message;
    overlay.style.display = 'flex';

    yesBtn.onclick = () => {
        overlay.style.display = 'none';
        onConfirm();
    };

    noBtn.onclick = () => {
        overlay.style.display = 'none';
    };
}
</script>
</body>
</html>