<?php
require 'dbconn.php';

// ✅ Fetch current settings from the correct table
$settings_query = $conn->query("SELECT maintenance_mode FROM site_settings LIMIT 1");
$settings = $settings_query ? $settings_query->fetch_assoc() : ['maintenance_mode' => 0];

// ✅ If maintenance mode is ON, show maintenance page
if (!empty($settings['maintenance_mode'])) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Maintenance Mode</title>
        <style>
            body {
                text-align: center;
                padding: 50px;
                font-family: Arial, sans-serif;
                background: #f8f9fa;
                color: #333;
            }
            h1 {
                font-size: 50px;
                color: #e67e22;
            }
            p {
                font-size: 20px;
            }
        </style>
    </head>
    <body>
        <h1>⚙️ Site Under Maintenance</h1>
        <p>We’re performing updates to improve your experience.<br>Please check back soon.</p>
    </body>
    </html>
    <?php
    exit(); // stop the rest of index.php from loading
}
?>

<?php
session_start();
require 'dbconn.php';// make sure this file connects to your st4nger DB

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'], $_POST['password'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Prepare and execute query
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // ✅ Secure password verification
        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_type'] = $user['type']; // ✅ added this line

            // ✅ Flash message instead of alert
            $_SESSION['flash_message'] = [
                'text' => "Welcome, {$user['name']}!",
                'type' => 'success'
            ];

            header("Location: admin/home.php");
            exit;
        } else {
            $_SESSION['flash_message'] = [
                'text' => "Invalid password.",
                'type' => 'error'
            ];
            header("Location: index.php");
            exit;
        }
    } else {
        $_SESSION['flash_message'] = [
            'text' => "No user found with that email.",
            'type' => 'error'
        ];
        header("Location: index.php");
        exit;
    }
}

$projects = 0;
$clients = 0;
$totalViews = 0;
$experience = 2;
$support = "24/7";

// ✅ 1. Projects Completed — use portfolio_items table
$projQuery = "SELECT COUNT(*) AS total_projects FROM portfolio_items WHERE status = 'published'";
if ($res = $conn->query($projQuery)) {
    $row = $res->fetch_assoc();
    $projects = $row['total_projects'] ?? 0;
}

// ✅ 2. Happy Clients — count all users (since there's no role column)
$clientQuery = "SELECT COUNT(*) AS total_clients FROM users";
if ($res = $conn->query($clientQuery)) {
    $row = $res->fetch_assoc();
    $clients = $row['total_clients'] ?? 0;
}

// ✅ 3. Total Visitors — from analytics_data
$viewsQuery = "SELECT SUM(page_views) AS total_views FROM analytics_data";
if ($res = $conn->query($viewsQuery)) {
    $row = $res->fetch_assoc();
    $totalViews = $row['total_views'] ?? 0;
}

// Load site settings from database
$result = $conn->query("SELECT site_title, subtitle, site_description, subdescription, admin_email, address, phone, hero_image FROM site_settings WHERE id = 1");

if ($result && $result->num_rows > 0) {
    $settings = $result->fetch_assoc();
} else {
    // Default fallback if no record exists
    $settings = [
        'site_title' => 'St4nger',
        'subtitle' => 'Development Services',
        'site_description' => "Let's take your business further — smarter, faster, and more productive.",
        'subdescription' => "We provide innovative digital solutions built to help you grow and succeed in the modern digital landscape.",
        'admin_email' => 'hacknet395@gmail.com',
        'address' => 'Cadawinonan, Dumaguete City, Negros Oriental',
        'phone' => '09056152262',
        'hero_image' => 'image/background.avif'
    ];
}

// Ensure hero image fallback
$hero_image = $settings['hero_image'] ?? 'image/background.avif';

?>

<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <title><?php echo htmlspecialchars($settings['site_title']); ?></title>
    <style>
        /* Modern CSS Reset and Base Styles */
        :root {
            --primary: #075aae;
            --primary-dark: #054a8c;
            --primary-light: #1e7fd6;
            --secondary: #02CA02;
            --secondary-dark: #029a02;
            --accent: #ff6b00;
            --accent-light: #ff8c3a;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --white: #ffffff;
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.08);
            --shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
            --shadow-lg: 0 8px 30px rgba(0, 0, 0, 0.15);
            --shadow-xl: 0 20px 60px rgba(0, 0, 0, 0.2);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --gradient-primary: linear-gradient(135deg, #075aae 0%, #1e7fd6 100%);
            --gradient-secondary: linear-gradient(135deg, #02CA02 0%, #03e003 100%);
            --gradient-hero: linear-gradient(135deg, rgba(2, 1, 3, 0.95) 0%, rgba(30, 127, 214, 0.92) 100%);
            --gradient-accent: linear-gradient(135deg, #ff6b00 0%, #ff8c3a 100%);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            line-height: 1.6;
            color: var(--dark);
            overflow-x: hidden;
            background: var(--white);
        }

        h1, h2, h3, h4, h5, h6 {
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
        }

        h1 { font-size: 2.5rem; }
        h2 { font-size: 2rem; }
        h3 { font-size: 1.5rem; }

        p {
            margin-bottom: 1rem;
            line-height: 1.7;
        }

        a {
            text-decoration: none;
            color: var(--primary);
            transition: var(--transition);
        }

        a:hover {
            color: var(--primary-dark);
        }

        .container {
            width: 100%;
           margin: 10px;
            padding: 0 20px;
        }

        .btn {
            display: inline-block;
            padding: 16px 36px;
            background: var(--gradient-primary);
            color: var(--white);
            border: none;
            border-radius: 50px;
            font-weight: 600;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
            font-size: 1rem;
            box-shadow: 0 4px 15px rgba(7, 90, 174, 0.4);
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(7, 90, 174, 0.5);
            color: var(--white);
        }

        .btn:active {
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: var(--gradient-secondary);
            color: white;
            box-shadow: 0 4px 15px rgba(2, 202, 2, 0.4);
        }

        .btn-secondary:hover {
            box-shadow: 0 8px 25px rgba(2, 202, 2, 0.5);
            color: white;
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--white);
            color: var(--white);
            box-shadow: none;
        }

        .btn-outline:hover {
            background: var(--white);
            color: var(--primary);
            box-shadow: 0 8px 25px rgba(255, 255, 255, 0.3);
        }

        section {
            padding: 100px 0;
            position: relative;
        }

        .section-title {
            text-align: center;
            margin-bottom: 70px;
            animation: fadeInUp 0.8s ease;
        }

        .section-title h2 {
            position: relative;
            display: inline-block;
            margin-bottom: 20px;
            font-size: 2.8rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .section-title h2::before {
            content: '';
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: var(--gradient-accent);
            border-radius: 2px;
        }

        .section-title h2:after {
            content: '';
            position: absolute;
            bottom: -12px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: var(--gradient-primary);
            border-radius: 2px;
        }

        .section-title p {
            color: var(--gray);
            font-size: 1.15rem;
            max-width: 650px;
            margin: 0 auto;
        }

        /* Floating Animation */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        /* Pulse Animation */
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        /* Header Styles */
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            box-shadow: var(--shadow-sm);
            z-index: 1000;
            transition: var(--transition);
        }

        header.scrolled {
            box-shadow: var(--shadow);
            background: rgba(255, 255, 255, 0.98);
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
        }

        .logo {
            display: flex;
            align-items: center;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
        }

        .logo::after {
            content: '👑';
            position: absolute;
            top: -10px;
            right: -15px;
            font-size: 1.2rem;
            opacity: 0;
            transition: var(--transition);
        }

        .logo:hover::after {
            opacity: 1;
            animation: float 2s ease-in-out infinite;
        }

        .logo:hover {
            transform: scale(1.05);
        }

        .logo img {
            height: 70px;
            width:80px;
            margin-right: 12px;
            filter: brightness(0.6);
            transition: var(--transition);
        }
        
        .logo:hover img {
            filter: brightness(0.5) drop-shadow(0 0 10px rgba(7, 90, 174, 0.5));
        }

        .logo-text h1 {
            font-size: 1.6rem;
            margin-bottom: 0;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .logo-text p {
            font-size: 0.85rem;
            margin-bottom: 0;
            color: var(--gray);
            font-weight: 500;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 5px;
        }

        nav a {
            font-weight: 600;
            color: var(--dark);
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 50px;
            transition: var(--transition);
            font-size: 0.95rem;
                        margin-right: 20px;
            position: relative;
        }

        nav a::before {
            content: '';
            position: absolute;
            bottom: 8px;
            left: 50%;
            transform: translateX(-50%) scaleX(0);
            width: 60%;
            height: 2px;
            background: var(--gradient-primary);
            transition: transform 0.3s ease;
        }

        nav a:hover::before {
            transform: translateX(-50%) scaleX(1);
        }

        nav a:hover {
            color: var(--primary);
            background: linear-gradient(135deg, rgba(7, 90, 174, 0.1) 0%, rgba(30, 127, 214, 0.05) 100%);
            transform: translateY(-2px);
        }

        .mobile-menu-btn {
            display: none;
            background: var(--gradient-primary);
            border: none;
            font-size: 1.3rem;
            cursor: pointer;
            color: white;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            box-shadow: 0 4px 12px rgba(7, 90, 174, 0.3);
            transition: var(--transition);
        }

        .mobile-menu-btn:hover {
            transform: rotate(90deg) scale(1.1);
            box-shadow: 0 6px 20px rgba(7, 90, 174, 0.4);
        }

        /* Dropdown Menu */
        .dropdown {
            display: none;
            position: absolute;
            top: 75px;
            left: 20px;
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-xl);
            width: 160px;
            z-index: 10;
            padding: 15px;
            animation: slideInDown 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid rgba(7, 90, 174, 0.1);
        }

        .dropdown.active {
            display: block;
        }

        .dropdown button {
            width: 100%;
            background: var(--gradient-primary);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 50px;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(7, 90, 174, 0.3);
            font-size: 0.95rem;
        }

        .dropdown button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(7, 90, 174, 0.4);
        }

        /* Modal Background */
        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(8px);
            animation: fadeIn 0.3s ease;
        }

        /* Modal Content */
        .modal-content {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            margin: 6% auto;
            padding: 50px;
            border-radius: 24px;
            width: 420px;
            max-width: 90%;
            box-shadow: var(--shadow-xl);
            position: relative;
            animation: slideInDown 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(7, 90, 174, 0.1);
        }

        .modal-content::before {
            content: '🔐';
            position: absolute;
            top: -30px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 3rem;
            background: var(--gradient-primary);
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            box-shadow: 0 8px 25px rgba(7, 90, 174, 0.4);
        }

        .modal-content h2 {
            margin-bottom: 35px;
            margin-top: 20px;
            color: var(--dark);
            font-size: 2rem;
            text-align: center;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .close {
            position: absolute;
            top: 20px;
            right: 25px;
            font-size: 28px;
            color: var(--gray);
            cursor: pointer;
            transition: var(--transition);
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .close:hover {
            color: var(--dark);
            background: var(--light-gray);
            transform: rotate(90deg) scale(1.1);
        }

        .input-group {
            margin-bottom: 26px;
        }

        .input-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: var(--dark);
            font-size: 0.95rem;
        }

        .input-group input {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid var(--light-gray);
            border-radius: 12px;
            font-size: 1rem;
            transition: var(--transition);
            font-family: inherit;
            background: white;
        }

        .input-group input:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 4px rgba(7, 90, 174, 0.15);
            transform: translateY(-2px);
        }

        .btn-login {
            width: 100%;
            background: var(--gradient-primary);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1.05rem;
            box-shadow: 0 4px 15px rgba(7, 90, 174, 0.4);
            transition: var(--transition);
            margin-top: 10px;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(7, 90, 174, 0.5);
        }

        /* Hero Section */
        .hero {
            background: var(--gradient-hero), url('<?php echo $hero_image; ?>');
            background-size: cover;
            background-position: center;
            background-blend-mode: overlay;
            color: var(--white);
            padding: 200px 0 140px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 50%, rgba(255,107,0,0.2) 0%, transparent 50%),
                radial-gradient(circle at 80% 50%, rgba(2,202,2,0.2) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 8s ease-in-out infinite;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 100px;
            background: var(--white);
            clip-path: polygon(0 50%, 100% 0, 100% 100%, 0 100%);
        }

        .hero .container {
            position: relative;
            z-index: 1;
        }

        .hero h1 {
            font-size: 4rem;
            margin-bottom: 28px;
            animation: fadeInUp 0.8s ease;
            font-weight: 900;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            line-height: 1.2;
        }

        .hero h1 span {
            background: linear-gradient(135deg, #fff 0%, #e3f2ff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero p {
            font-size: 1.4rem;
            max-width: 750px;
            margin: 0 auto 50px;
            opacity: 0.98;
            animation: fadeInUp 0.8s ease 0.2s both;
            line-height: 1.9;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .hero-btns {
            display: flex;
            justify-content: center;
            gap: 25px;
            animation: fadeInUp 0.8s ease 0.4s both;
        }

        .hero .btn {
            background: var(--white);
            color: var(--primary);
            font-size: 1.1rem;
            padding: 18px 40px;
            box-shadow: 0 8px 25px rgba(255, 255, 255, 0.3);
        }

        .hero .btn:hover {
            background: var(--light);
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(255, 255, 255, 0.4);
        }

        .hero .btn-outline {
            background: transparent;
            border-color: var(--white);
            color: var(--white);
            box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2);
        }

        .hero .btn-outline:hover {
            background: var(--white);
            color: var(--primary);
        }

        /* Stats Section */
        .stats {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            padding: 60px 0;
            margin-top: -50px;
            position: relative;
            z-index: 2;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
        }

        .stat-item {
            text-align: center;
            color: white;
            padding: 20px;
            transition: var(--transition);
        }

        .stat-item:hover {
            transform: translateY(-10px);
        }

        .stat-number {
            font-size: 3.5rem;
            font-weight: 900;
            display: block;
            margin-bottom: 10px;
            text-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .stat-label {
            font-size: 1.1rem;
            opacity: 0.95;
            font-weight: 500;
        }

        /* About Section */
        .about {
            background: linear-gradient(180deg, var(--white) 0%, #f0f4f8 100%);
        }

        .about-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 35px;
        }

        .about-item {
            background: var(--white);
            padding: 40px;
            border-radius: 20px;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .about-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--gradient-primary);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .about-item:hover::before {
            transform: scaleX(1);
        }

        .about-item:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
            border-color: rgba(7, 90, 174, 0.2);
        }

        .about-item::after {
            content: '✨';
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 2rem;
            opacity: 0;
            transition: var(--transition);
        }

        .about-item:hover::after {
            opacity: 0.3;
            animation: float 2s ease-in-out infinite;
        }

        .about-item h3 {
            color: var(--primary);
            margin-bottom: 18px;
            font-size: 1.4rem;
        }

        .about-item p {
            color: var(--gray);
            line-height: 1.8;
        }

        /* Why Us Section */
        .why-us {
            background: var(--gradient-primary);
            color: var(--white);
            position: relative;
            overflow: hidden;
        }

        .why-us::before {
            content: '';
            position: absolute;
            top: -50px;
            left: 0;
            right: 0;
            height: 100px;
            background: #f0f4f8;
            clip-path: polygon(0 0, 100% 0, 100% 60%, 0 100%);
        }

        .why-us::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 6s ease-in-out infinite;
        }

        .why-us .container {
            position: relative;
            z-index: 1;
        }

        .why-us .section-title h2,
        .why-us .section-title p {
            color: var(--white);
        }

        .why-us .section-title h2 {
            background: linear-gradient(135deg, #fff 0%, #e3f2ff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .why-us .section-title h2::before {
            background: var(--gradient-accent);
        }

        .why-us .section-title h2:after {
            background: var(--white);
        }

        .why-us-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
        }

        .why-us-item {
            text-align: center;
            padding: 40px 30px;
            background: rgba(255, 255, 255, 0.12);
            border-radius: 20px;
            backdrop-filter: blur(10px);
            transition: var(--transition);
            border: 2px solid rgba(255, 255, 255, 0.25);
            position: relative;
        }

        .why-us-item::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 20px;
            padding: 2px;
            background: linear-gradient(135deg, rgba(255,255,255,0.3), rgba(255,255,255,0.1));
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .why-us-item:hover::before {
            opacity: 1;
        }

        .why-us-item:hover {
            background: rgba(255, 255, 255, 0.18);
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .why-us-item i {
            font-size: 3.5rem;
            margin-bottom: 28px;
            color: var(--secondary);
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));
            display: inline-block;
            transition: var(--transition);
        }

        .why-us-item:hover i {
            transform: scale(1.2) rotate(10deg);
        }

        .why-us-item h3 {
            margin-bottom: 18px;
            font-size: 1.4rem;
        }

        .why-us-item p {
            line-height: 1.8;
            opacity: 0.95;
        }

        /* Services Section */
        .services {
            background: var(--white);
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 15px;
        }

        .service-card {
            background: var(--white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            border: 2px solid transparent;
            position: relative;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: var(--gradient-primary);
            transform: scaleX(0);
            transition: transform 0.3s ease;
            z-index: 1;
        }

        .service-card:hover::before {
            transform: scaleX(1);
        }

        .service-card:hover {
            transform: translateY(-15px);
            box-shadow: var(--shadow-xl);
            border-color: rgba(7, 90, 174, 0.2);
        }

        .service-img {
            height: 240px;
            overflow: hidden;
            position: relative;
        }

        .service-img::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(180deg, transparent 0%, rgba(7, 90, 174, 0.4) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .service-card:hover .service-img::after {
            opacity: 1;
        }

        .service-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .service-card:hover .service-img img {
            transform: scale(1.15);
        }

        .service-content {
            padding: 35px;
        }

        .service-content h3 {
            color: var(--primary);
            margin-bottom: 18px;
            font-size: 1.5rem;
        }

        .service-content p {
            margin-bottom: 28px;
            color: var(--gray);
            line-height: 1.8;
        }

        /* Contact Section */
        .contact {
            background: linear-gradient(180deg, #f0f4f8 0%, var(--white) 100%);
        }

        .contact-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 50px;
        }

        .contact-info h3 {
            margin-bottom: 28px;
            color: var(--primary);
            font-size: 1.8rem;
        }

        .contact-info > p {
            color: var(--gray);
            margin-bottom: 40px;
            line-height: 1.9;
            font-size: 1.05rem;
        }

        .contact-details {
            margin-bottom: 40px;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 28px;
            padding: 25px;
            background: var(--white);
            border-radius: 16px;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            border: 2px solid transparent;
        }

        .contact-item:hover {
            transform: translateX(8px);
            box-shadow: var(--shadow-lg);
            border-color: rgba(7, 90, 174, 0.2);
        }

        .contact-item i {
            margin-right: 20px;
            color: var(--primary);
            font-size: 1.6rem;
            margin-top: 3px;
            background: linear-gradient(135deg, rgba(7, 90, 174, 0.1) 0%, rgba(30, 127, 214, 0.05) 100%);
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            transition: var(--transition);
        }

        .contact-item:hover i {
            transform: scale(1.1) rotate(5deg);
            background: var(--gradient-primary);
            color: white;
        }

        .contact-item h4 {
            margin-bottom: 6px;
            font-size: 1.05rem;
            color: var(--dark);
        }

        .contact-item p {
            margin: 0;
            color: var(--gray);
        }

        .social-links {
            display: flex;
            gap: 18px;
        }

        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 55px;
            height: 55px;
            background: var(--gradient-primary);
            color: var(--white);
            border-radius: 50%;
            transition: var(--transition);
            box-shadow: 0 4px 12px rgba(7, 90, 174, 0.3);
            position: relative;
        }

        .social-links a::before {
            content: '';
            position: absolute;
            inset: -4px;
            border-radius: 50%;
            background: var(--gradient-primary);
            z-index: -1;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .social-links a:hover::before {
            opacity: 0.3;
            animation: pulse 1.5s ease-in-out infinite;
        }

        .social-links a:hover {
            transform: translateY(-8px) scale(1.1);
            box-shadow: 0 8px 25px rgba(7, 90, 174, 0.5);
        }

        .contact-form {
            background: var(--white);
            padding: 45px;
            border-radius: 24px;
            box-shadow: var(--shadow-lg);
            border: 2px solid rgba(7, 90, 174, 0.1);
            position: relative;
        }

        .contact-form::before {
            content: '💬';
            position: absolute;
            top: -25px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 2.5rem;
            background: var(--gradient-primary);
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            box-shadow: 0 8px 25px rgba(7, 90, 174, 0.4);
        }

        .form-group {
            margin-bottom: 26px;
        }

        .form-group label {
            display: block;
            margin-bottom: 12px;
            font-weight: 600;
            color: var(--dark);
        }

        .form-control {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid var(--light-gray);
            border-radius: 12px;
            font-family: inherit;
            transition: var(--transition);
            font-size: 1rem;
            background: white;
        }

        .form-control:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 4px rgba(7, 90, 174, 0.15);
            transform: translateY(-2px);
        }

        textarea.form-control {
            min-height: 160px;
            resize: vertical;
        }

        .form-text {
            font-size: 0.9rem;
            color: var(--gray);
            margin-top: 8px;
            display: block;
        }

        /* Technologies Section */
        .technologies {
            background: linear-gradient(135deg, var(--white) 0%, #f0f4f8 100%);
            padding: 90px 0;
        }

        .technologies-logos {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 50px;
            margin-top: 60px;
        }

        .tech-logo {
            width: 80px;
            height: 80px;
            object-fit: contain;
            transition: var(--transition);
            filter: grayscale(60%);
            opacity: 0.7;
            cursor: pointer;
        }

        .tech-logo:hover {
            transform: scale(1.3) translateY(-10px) rotate(5deg);
            filter: grayscale(0%) drop-shadow(0 10px 20px rgba(7, 90, 174, 0.3));
            opacity: 1;
        }

        /* CTA Section */
        .cta {
            background: var(--gradient-primary);
            color: white;
            padding: 80px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 50%, rgba(255,255,255,0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 50%, rgba(255,255,255,0.1) 0%, transparent 50%);
        }

        .cta .container {
            position: relative;
            z-index: 1;
        }

        .cta h2 {
            font-size: 2.8rem;
            margin-bottom: 24px;
            color: white;
        }

        .cta p {
            font-size: 1.3rem;
            margin-bottom: 40px;
            opacity: 0.95;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        .cta .btn {
            background: white;
            color: var(--primary);
            font-size: 1.15rem;
            padding: 18px 45px;
            box-shadow: 0 8px 30px rgba(255, 255, 255, 0.3);
        }

        .cta .btn:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 40px rgba(255, 255, 255, 0.4);
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, #1a1a1a 0%, var(--dark) 100%);
            color: var(--white);
            padding: 80px 0 30px;
            position: relative;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-primary);
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 50px;
            margin-bottom: 60px;
        }

        .footer-col h3 {
            color: var(--white);
            margin-bottom: 28px;
            font-size: 1.4rem;
            position: relative;
            padding-bottom: 15px;
        }

        .footer-col h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--gradient-primary);
        }

        .footer-col p {
            opacity: 0.85;
            line-height: 1.9;
        }

        .footer-col ul {
            list-style: none;
        }

        .footer-col ul li {
            margin-bottom: 14px;
        }

        .footer-col ul li a {
            color: rgba(255, 255, 255, 0.8);
            transition: var(--transition);
            display: inline-block;
        }

        .footer-col ul li a:hover {
            color: var(--white);
            transform: translateX(8px);
        }

        .footer-col ul li i {
            margin-right: 12px;
            color: var(--primary-light);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.95rem;
            opacity: 0.8;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInDown {
            from {
                transform: translateY(-60px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Form Submission States */
        .form-submitting {
            opacity: 0.7;
            pointer-events: none;
        }

        .form-submitting .btn {
            background: var(--gray);
            cursor: not-allowed;
        }

        /* Scroll to top button */
        .scroll-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 55px;
            height: 55px;
            background: var(--gradient-primary);
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            box-shadow: 0 6px 20px rgba(7, 90, 174, 0.4);
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
            z-index: 999;
        }

        .scroll-to-top.visible {
            opacity: 1;
            visibility: visible;
        }

        .scroll-to-top:hover {
            transform: translateY(-8px) scale(1.1);
            box-shadow: 0 10px 30px rgba(7, 90, 174, 0.5);
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            h1 { font-size: 2.2rem; }
            h2 { font-size: 1.8rem; }
            .hero h1 { font-size: 3rem; }
            .hero p { font-size: 1.2rem; }
            .hero-btns {
                flex-direction: column;
                align-items: center;
            }
            .hero-btns .btn {
                width: 100%;
                max-width: 320px;
            }
            section {
                padding: 80px 0;
            }
            .section-title h2 {
                font-size: 2.3rem;
            }
            .cta h2 {
                font-size: 2.3rem;
            }
        }

        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: flex;
                align-items: center;
                justify-content: center;
            }

            nav {
                position: fixed;
                top: 95px;
                left: 0;
                width: 100%;
                background: rgba(255, 255, 255, 0.98);
                backdrop-filter: blur(15px);
                box-shadow: var(--shadow-lg);
                transform: translateY(-100%);
                opacity: 0;
                visibility: hidden;
                transition: var(--transition);
            }

            nav.active {
                transform: translateY(0);
                opacity: 1;
                visibility: visible;
            }

            nav ul {
                flex-direction: column;
                padding: 25px;
                gap: 0;
            }

            nav li {
                margin: 0 0 12px 0;
            }

            nav a {
                display: block;
                padding: 14px 18px;
            }

            .hero {
                padding: 160px 0 110px;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .hero p {
                font-size: 1.1rem;
            }

            section {
                padding: 70px 0;
            }

            .modal-content {
                padding: 40px 30px;
            }

            .stats-container {
                gap: 30px;
            }

            .stat-number {
                font-size: 3rem;
            }

            .technologies-logos {
                gap: 35px;
            }

            .scroll-to-top {
                bottom: 20px;
                right: 20px;
                width: 50px;
                height: 50px;
            }
        }

        @media (max-width: 576px) {
            .container {
                padding: 0 15px;
            }

            .hero h1 { font-size: 2rem; }
            .hero p { font-size: 1rem; }
            .hero { padding: 140px 0 90px; }
            
            h1 { font-size: 1.8rem; }
            h2 { font-size: 1.5rem; }
            
            .section-title h2 {
                font-size: 2rem;
            }

            .about-item,
            .service-card,
            .contact-form {
                padding: 30px;
            }

            .technologies-logos {
                gap: 30px;
            }

            .tech-logo {
                width: 65px;
                height: 65px;
            }

            .btn {
                padding: 14px 28px;
                font-size: 0.95rem;
            }

            .cta h2 {
                font-size: 2rem;
            }

            .cta p {
                font-size: 1.1rem;
            }

            .stat-number {
                font-size: 2.5rem;
            }

            .modal-content {
                padding: 35px 25px;
            }
        }
      .captcha-box {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
    font-family: Arial, sans-serif;
    background: #f5f5f5;
    padding: 10px 14px;
    border-radius: 10px;
    border: 1px solid #ddd;
    width: fit-content;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.captcha-box input[type="checkbox"] {
    transform: scale(1.3);
    cursor: pointer;
}
    </style>
    <link rel="stylesheet" href="css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header id="header">
       <div class="container header-container">
            <div class="logo" id="logo">
                <img src="image/logo.png" alt="St4nger Dev">
                <div class="logo-text">
    <h1><?php echo htmlspecialchars($settings['site_title']); ?></h1>
    <p><?php echo htmlspecialchars($settings['subtitle']); ?></p>
</div>

            </div>

            <!-- Login Dropdown/Button -->
            <div class="dropdown" id="loginDropdown">
                <button id="loginBtn" class="btn-login-header">Login</button>
            </div>

            <button class="mobile-menu-btn" id="mobileMenuBtn">
                <i class="fas fa-bars"></i>
            </button>
            <nav id="mainNav">
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
        </div>

        <!-- Login Modal -->
        <div id="loginModal" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <h2>Welcome Back</h2>
                <form id="loginForm" method="POST" action="index.php">
                    <div class="input-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="Enter your email" required>
                    </div>
                    <div class="input-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    </div>
                    <button type="submit" class="btn-login">Login</button>
                </form>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
          <h1>
    <span><?php echo htmlspecialchars($settings['site_description']); ?></span>
</h1>
          <p><?php echo htmlspecialchars($settings['subdescription']); ?></p>
            <div class="hero-btns">
                <a href="#services" class="btn">Explore Our Services</a>
                <a href="#contact" class="btn btn-outline">Get Started Today</a>
            </div>
        </div>
    </section>

 <!-- Stats Section -->
<section class="stats">
    <div class="container">
        <div class="stats-container">
            <div class="stat-item">
                <span class="stat-number"><?php echo $projects; ?>+</span>
                <span class="stat-label">Projects Completed</span>
            </div>
            <div class="stat-item">
                <span class="stat-number"><?php echo $clients; ?>+</span>
                <span class="stat-label">Happy Clients</span>
            </div>
            <div class="stat-item">
                <span class="stat-number"><?php echo $experience; ?>+</span>
                <span class="stat-label">Years Experience</span>
            </div>
            <div class="stat-item">
                <span class="stat-number"><?php echo number_format($totalViews); ?></span>
                <span class="stat-label">Total Visitors</span>
            </div>
        </div>
    </div>
</section>
    <!-- About Section -->
    <section class="about" id="about">
        <div class="container">
            <div class="section-title">
                <h2>About Us</h2>
                <p>Empowering businesses to thrive in the digital era through innovation, collaboration, and smart technology solutions.</p>
            </div>
            <div class="about-content">
                <div class="about-item">
                    <h3>🚀 Business Integration</h3>
                    <p>We connect and align business operations to create seamless workflows, driving efficiency, innovation, and sustainable growth across industries.</p>
                </div>
                <div class="about-item">
                    <h3>🤝 Community Focus</h3>
                    <p>We believe in the power of community — fostering collaboration, shared learning, and mutual support to strengthen business ecosystems.</p>
                </div>
                <div class="about-item">
                    <h3>⭐ Exclusive Partnerships</h3>
                    <p>Through strategic collaborations, we help business owners expand their reach, enhance visibility, and achieve greater market impact.</p>
                </div>
                <div class="about-item">
                    <h3>💡 Market Transformation</h3>
                    <p>We guide businesses in transitioning from traditional models to digital-first strategies, unlocking new opportunities in the modern marketplace.</p>
                </div>
            </div>
        </div>
    </section>

   <!-- Why Us Section -->
    <section class="why-us">
        <div class="container">
            <div class="section-title">
                <h2>Why Choose <?php echo htmlspecialchars($settings['site_title']); ?> <?php echo htmlspecialchars($settings['subtitle']); ?>?</h2>
                <p>Building software solutions that drive innovation and deliver real results for your business.</p>
            </div>
            <div class="why-us-content">
                <div class="why-us-item">
                    <i class="fas fa-bullseye"></i>
                    <h3>Precision Engineering</h3>
                    <p>We develop robust, high-quality software tailored to your business needs, ensuring performance and reliability.</p>
                </div>
                <div class="why-us-item">
                    <i class="fas fa-rocket"></i>
                    <h3>Rapid Development</h3>
                    <p>Accelerate your projects with our agile processes, delivering functional solutions faster without compromising quality.</p>
                </div>
                <div class="why-us-item">
                    <i class="fas fa-lightbulb"></i>
                    <h3>Innovative Solutions</h3>
                    <p>We leverage the latest technologies and creative approaches to solve complex problems and drive digital transformation.</p>
                </div>
                <div class="why-us-item">
                    <i class="fas fa-handshake"></i>
                    <h3>Collaborative Partnership</h3>
                    <p>Work closely with our team throughout the development lifecycle to ensure your vision is realized and your goals are achieved.</p>
                </div>
            </div>
        </div>
    </section>

 <!-- Services Section -->
<section class="services" id="services">
    <div class="container">
        <div class="section-title">
            <h2>Our Services</h2>
            <p>Cutting-edge digital solutions to empower your business and accelerate growth</p>
        </div>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-img">
                    <img src="image/app.jfif" alt="Application Development">
                </div>
                <div class="service-content">
                    <h3>📱 Application Development</h3>
                    <p>We build scalable, high-performance applications tailored to your business needs, ensuring seamless user experiences across all platforms.</p>
                    <a href="portfolio/web-development.php?category=application-development" class="btn btn-secondary">View Projects</a>
                </div>
            </div>
            <div class="service-card">
                <div class="service-img">
                    <img src="image/web.jpg" alt="Web Development">
                </div>
                <div class="service-content">
                    <h3>🌐 Web Development</h3>
                    <p>Create responsive, modern websites that engage users and strengthen your online presence, with full design, development, and maintenance support.</p>
                    <a href="portfolio/web-development.php?category=web-development" class="btn btn-secondary">View Projects</a>
                </div>
            </div>
            <div class="service-card">
                <div class="service-img">
                    <img src="image/soft.jpg" alt="Software Development">
                </div>
                <div class="service-content">
                    <h3>💻 Software Development</h3>
                    <p>Custom software solutions designed to streamline your business processes and enhance operational efficiency.</p>
                    <a href="portfolio/web-development.php?category=software-development" class="btn btn-secondary">View Projects</a>
                </div>
            </div>
            <div class="service-card">
                <div class="service-img">
                    <img src="image/it.jpg" alt="Computer Services">
                </div>
                <div class="service-content">
                    <h3>🔧 IT & Computer Services</h3>
                    <p>Comprehensive tech support, from device repair and upgrades to data backup, recovery, and system optimization for seamless operations.</p>
                    <a href="portfolio/web-development.php?category=it-services" class="btn btn-secondary">View Projects</a>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="container">
            <div class="section-title">
                <h2>Contact Us</h2>
                <p>Let's start a conversation about your next project</p>
            </div>
            <div class="contact-container">
                <div class="contact-info">
                    <h3>Have questions or need more information?</h3>
                    <p>Get in touch with us through the information below or send us a message. We're here to help!</p>
                    
                    <div class="contact-details">
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <h4>Address</h4>
                                <p><?php echo htmlspecialchars($settings['address']); ?></p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <div>
                                <h4>Phone</h4>
                                 <p><?php echo htmlspecialchars($settings['phone']); ?></p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                           <div>
    <h4>Email</h4>
    <p><?php echo htmlspecialchars($settings['admin_email']); ?></p>
</div>


                        </div>
                    </div>
                    
                    <div class="social-links">
                        <a href="https://www.facebook.com/st4nger.dev" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.fiverr.com/users/charlieamihoy/manage_gigs" target="_blank" title="Fiverr">
                            <i class="fas fa-link"></i>
                        </a>
                        <a href="https://www.linkedin.com/in/charlie-amihoy-jr-20a46a324/" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                
                <div class="contact-form">
    <form id="contactForm">
        <div class="form-group">
            <small class="form-text">
                📝 Please enter your valid information here and we'll get back to you soon.
            </small>
        </div>

        <div class="form-group">
            <label for="name">Your Name</label>
            <input type="text" id="name" name="name" class="form-control" placeholder="e.g. John Doe" required>
        </div>

        <div class="form-group">
            <label for="contact_email">Your Email</label>
            <input type="email" id="contact_email" name="email" class="form-control" placeholder="e.g. john@example.com" required>
            <small class="form-text">
                We'll use this to contact you back
            </small>
        </div>

        <div class="form-group">
            <label for="subject">Subject</label>
            <select id="subject" name="subject" class="form-control" required>
                <option value="">-- Select Subject --</option>
                <option value="Web Development">Web Development</option>
                <option value="Application Development">Application Development</option>
                <option value="Software Development">Software Development</option>
                <option value="IT & Computer Services">IT & Computer Services</option>
                <option value="Other">Others</option>
            </select>
            <small class="form-text">
                If others, please specify in the message
            </small>
        </div>

        <div class="form-group">
            <label for="message">Your Message</label>
            <textarea id="message" name="message" class="form-control" placeholder="Tell us about your project..." required></textarea>
        </div>
<!-- Keep your existing CAPTCHA button -->
<div id="captchaBox" style="margin-bottom: 15px;">
    <button type="button" id="verifyCaptchaBtn" 
        style="padding: 10px 20px; border: none; border-radius: 5px; background: #075aae; color: white; cursor: pointer;">
        <i class="fas fa-robot"></i> Verify if you're not a robot
    </button>
</div>

<!-- Add this hidden CAPTCHA challenge section -->
<div id="captchaChallenge" style="display: none; margin-top: 15px; padding: 15px; background: #f8f9fa; border-radius: 8px; border: 1px solid #ddd;">
    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 10px;">
        <span id="captchaText" style="font-family: 'Courier New', monospace; font-size: 20px; font-weight: bold; letter-spacing: 3px; background: white; padding: 8px 15px; border-radius: 4px; border: 1px solid #ccc;"></span>
        <button type="button" id="refreshCaptcha" style="background: none; border: none; cursor: pointer; color: #075aae; font-size: 16px;" title="Refresh CAPTCHA">
            <i class="fas fa-redo-alt"></i>
        </button>
    </div>
    <div style="display: flex; align-items: center; gap: 10px;">
        <input type="text" id="captchaInput" class="form-control" placeholder="Enter the code above" style="max-width: 200px;">
        <button type="button" id="submitCaptcha" style="padding: 8px 15px; border: none; border-radius: 4px; background: #28a745; color: white; cursor: pointer;">
            Verify
        </button>
    </div>
    <small class="form-text" style="display: block; margin-top: 5px;">Type the characters you see in the image</small>
</div>
        <button type="submit" class="btn" id="submitBtn" disabled>Send Message</button>
    </form>
</div>

            </div>
        </div>
    </section>

  <!-- Technologies Section -->
    <section class="technologies">
        <div class="container">
            <div class="section-title">
                <h2>Technologies We Use</h2>
                <p>Our expertise spans the latest programming languages and frameworks to deliver cutting-edge solutions</p>
            </div>
            <div class="technologies-logos">
                <img src="https://upload.wikimedia.org/wikipedia/commons/6/61/HTML5_logo_and_wordmark.svg" alt="HTML" class="tech-logo" title="HTML5">
                <img src="https://upload.wikimedia.org/wikipedia/commons/d/d5/CSS3_logo_and_wordmark.svg" alt="CSS" class="tech-logo" title="CSS3">
                <img src="https://upload.wikimedia.org/wikipedia/commons/6/6a/JavaScript-logo.png" alt="JavaScript" class="tech-logo" title="JavaScript">
                <img src="https://upload.wikimedia.org/wikipedia/en/3/30/Java_programming_language_logo.svg" alt="Java" class="tech-logo" title="Java">
                <img src="https://upload.wikimedia.org/wikipedia/commons/c/c3/Python-logo-notext.svg" alt="Python" class="tech-logo" title="Python">
                <img src="https://upload.wikimedia.org/wikipedia/commons/9/9a/Laravel.svg" alt="Laravel" class="tech-logo" title="Laravel">
                <img src="https://upload.wikimedia.org/wikipedia/commons/d/d9/Node.js_logo.svg" alt="Node.js" class="tech-logo" title="Node.js">
                <img src="https://upload.wikimedia.org/wikipedia/commons/4/4c/Typescript_logo_2020.svg" alt="TypeScript" class="tech-logo" title="TypeScript">
                <img src="https://upload.wikimedia.org/wikipedia/commons/2/27/PHP-logo.svg" alt="PHP" class="tech-logo" title="PHP">
                <img src="https://www.mysql.com/common/logos/logo-mysql-170x115.png" alt="MySQL" class="tech-logo" title="MySQL">
                <img src="https://upload.wikimedia.org/wikipedia/commons/b/b2/Bootstrap_logo.svg" alt="Bootstrap" class="tech-logo" title="Bootstrap">
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="container">
            <h2>Ready to Transform Your Business?</h2>
            <p>Let's work together to create something amazing. Get in touch with us today and let's bring your vision to life!</p>
            <a href="#contact" class="btn">Start Your Project Now</a>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-col">
                    <h3>St4nger Dev</h3>
                    <p>Let's take your business further — smarter, faster, and more productive. Your trusted partner in digital transformation.</p>
                </div>
                <div class="footer-col">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Our Services</h3>
                    <ul>
                        <li><a href="#">Application Development</a></li>
                        <li><a href="#">Web Development</a></li>
                        <li><a href="#">Software Development</a></li>
                        <li><a href="#">IT & Computer Services</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Contact Info</h3>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i><?php echo htmlspecialchars($settings['address']); ?></li>
                        <li><i class="fas fa-phone"></i><?php echo htmlspecialchars($settings['phone']); ?></li>
                        <li><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($settings['admin_email']); ?></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>Copyright © 2025 St4nger Dev | All Rights Reserved | Crafted with ❤️ in Dumaguete</p>
            </div>
        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <button class="scroll-to-top" id="scrollToTop">
        <i class="fas fa-arrow-up"></i>
    </button>

    <script src="js/sweetalert2.min.js"></script>

    <script>
        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mainNav = document.getElementById('mainNav');
        
        mobileMenuBtn.addEventListener('click', () => {
            mainNav.classList.toggle('active');
            const icon = mobileMenuBtn.querySelector('i');
            icon.classList.toggle('fa-bars');
            icon.classList.toggle('fa-times');
        });

        // Close mobile menu when clicking on a link
        document.querySelectorAll('#mainNav a').forEach(link => {
            link.addEventListener('click', () => {
                mainNav.classList.remove('active');
                const icon = mobileMenuBtn.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            });
        });

        // Header Scroll Effect
        const header = document.getElementById('header');
        
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Smooth Scrolling for Anchor Links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Contact Form Submission with Double Submission Prevention
        document.getElementById('contactForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const submitBtn = document.getElementById('submitBtn');
            const originalText = submitBtn.innerHTML;
            
            // Prevent double submission
            if (this.classList.contains('form-submitting')) {
                return;
            }

            // Add submitting state
            this.classList.add('form-submitting');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
            submitBtn.disabled = true;

            const formData = new FormData(this);

            try {
                const response = await fetch('process/process_form.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: result.message,
                        confirmButtonColor: '#075aae',
                        confirmButtonText: 'Great!'
                    });
                    this.reset();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: result.message,
                        confirmButtonColor: '#dc3545'
                    });
                }
            } catch (error) {
                console.error(error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred while sending your message. Please try again.',
                    confirmButtonColor: '#dc3545'
                });
            } finally {
                // Remove submitting state
                this.classList.remove('form-submitting');
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });

        // Toggle dropdown
        document.getElementById('logo').addEventListener('click', function(e) {
            e.stopPropagation();
            document.getElementById('loginDropdown').classList.toggle('active');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            const logo = document.getElementById('logo');
            const dropdown = document.getElementById('loginDropdown');
            if (!logo.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.remove('active');
            }
        });

        // Login Modal Logic
        const modal = document.getElementById('loginModal');
        const btn = document.getElementById('loginBtn');
        const closeBtn = document.querySelector('.close');

        // Open modal
        btn.onclick = (e) => {
            e.stopPropagation();
            modal.style.display = 'block';
            document.getElementById('loginDropdown').classList.remove('active');
            document.body.style.overflow = 'hidden';
        };

        // Close modal
        closeBtn.onclick = () => {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        };

        // Close when clicking outside modal
        window.onclick = (e) => {
            if (e.target === modal) {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        };

        // Prevent modal from closing when clicking inside
        document.querySelector('.modal-content').onclick = (e) => {
            e.stopPropagation();
        };

        // Scroll to Top Button
        const scrollToTopBtn = document.getElementById('scrollToTop');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                scrollToTopBtn.classList.add('visible');
            } else {
                scrollToTopBtn.classList.remove('visible');
            }
        });

        scrollToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Add scroll reveal animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe elements for animation
        document.querySelectorAll('.about-item, .service-card, .why-us-item, .contact-item, .stat-item, .tech-logo').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });

        // Counter Animation for Stats
        const animateCounter = (element, target, duration = 2000) => {
            let start = 0;
            const increment = target / (duration / 16);
            
            const updateCounter = () => {
                start += increment;
                if (start < target) {
                    element.textContent = Math.ceil(start) + '+';
                    requestAnimationFrame(updateCounter);
                } else {
                    element.textContent = target + '+';
                }
            };
            
            updateCounter();
        };

        // Observe stats for counter animation
        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.classList.contains('counted')) {
                    entry.target.classList.add('counted');
                    const number = entry.target.textContent.replace('+', '').replace('/', '');
                    if (!isNaN(number)) {
                        animateCounter(entry.target, parseInt(number));
                    }
                }
            });
        }, { threshold: 0.5 });

        document.querySelectorAll('.stat-number').forEach(stat => {
            statsObserver.observe(stat);
        });

        // Add parallax effect to hero
        window.addEventListener('scroll', () => {
            const scrolled = window.scrollY;
            const hero = document.querySelector('.hero');
            if (hero) {
                hero.style.transform = `translateY(${scrolled * 0.5}px)`;
            }
        });

        // Add typing effect to hero title (optional enhancement)
        const heroTitle = document.querySelector('.hero h1');
        if (heroTitle) {
            const text = heroTitle.textContent;
            heroTitle.textContent = '';
            let i = 0;
            
            const typeWriter = () => {
                if (i < text.length) {
                    heroTitle.textContent += text.charAt(i);
                    i++;
                    setTimeout(typeWriter, 30);
                }
            };
            
            // Start typing after page loads
            setTimeout(typeWriter, 500);
        }

   // Custom CAPTCHA Implementation
let captchaVerified = false;
let currentCaptcha = '';

document.addEventListener('DOMContentLoaded', () => {
    const verifyCaptchaBtn = document.getElementById('verifyCaptchaBtn');
    const captchaChallenge = document.getElementById('captchaChallenge');
    const captchaInput = document.getElementById('captchaInput');
    const refreshCaptchaBtn = document.getElementById('refreshCaptcha');
    const submitCaptchaBtn = document.getElementById('submitCaptcha');
    const captchaText = document.getElementById('captchaText');
    const submitBtn = document.getElementById('submitBtn');
    const form = document.getElementById('contactForm');

    // ✅ Generate random CAPTCHA text
    function generateCaptcha() {
        const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
        let captcha = '';
        for (let i = 0; i < 6; i++) {
            captcha += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        return captcha;
    }

    // ✅ Initialize CAPTCHA
    function initCaptcha() {
        currentCaptcha = generateCaptcha();
        captchaText.textContent = currentCaptcha;
        captchaInput.value = '';
        captchaInput.style.borderColor = '#ddd';
        captchaInput.style.boxShadow = 'none';
    }

    // ✅ Show CAPTCHA challenge
    function showCaptchaChallenge() {
        captchaChallenge.style.display = 'block';
        initCaptcha();
        captchaInput.focus();
    }

    // ✅ Verify CAPTCHA input
    function verifyCaptchaInput() {
        const userInput = captchaInput.value.trim();
        
        if (userInput === '') {
            Swal.fire({
                icon: 'warning',
                title: 'Empty CAPTCHA',
                text: 'Please enter the CAPTCHA code',
                confirmButtonColor: '#f0ad4e'
            });
            return;
        }

        if (userInput === currentCaptcha) {
            captchaVerified = true;
            verifyCaptchaBtn.innerHTML = '<i class="fas fa-check-circle"></i> Verified';
            verifyCaptchaBtn.style.background = '#28a745';
            verifyCaptchaBtn.disabled = true;
            captchaChallenge.style.display = 'none';
            submitBtn.disabled = false;
            
            // ✅ Start auto-reset timer when verified
            startAutoResetTimer();
            
            Swal.fire({
                icon: 'success',
                title: 'Verified!',
                text: 'You have successfully verified you are not a robot',
                confirmButtonColor: '#28a745',
                timer: 2000,
                showConfirmButton: false
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Invalid CAPTCHA',
                text: 'The code you entered is incorrect. Please try again.',
                confirmButtonColor: '#dc3545'
            });
            initCaptcha(); // Generate new CAPTCHA on failure
            captchaInput.focus();
        }
    }

    // ✅ Auto-reset CAPTCHA after 30 minutes
    let autoResetTimer;
    function startAutoResetTimer() {
        // Clear any existing timer
        if (autoResetTimer) {
            clearTimeout(autoResetTimer);
        }
        
        // Set new timer for 30 minutes
        autoResetTimer = setTimeout(() => {
            if (captchaVerified) {
                resetCaptcha();
                Swal.fire({
                    icon: 'info',
                    title: 'Session Expired',
                    text: 'CAPTCHA verification has expired. Please verify again.',
                    confirmButtonColor: '#075aae',
                    timer: 3000,
                    showConfirmButton: false
                });
            }
        }, 30 * 60 * 1000); // 30 minutes
    }

    // ✅ Event Listeners
    verifyCaptchaBtn.addEventListener('click', showCaptchaChallenge);
    
    refreshCaptchaBtn.addEventListener('click', function(e) {
        e.preventDefault();
        initCaptcha();
        captchaInput.focus();
    });

    submitCaptchaBtn.addEventListener('click', verifyCaptchaInput);

    // ✅ Allow pressing Enter in CAPTCHA input
    captchaInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            verifyCaptchaInput();
        }
    });

    // ✅ Handle form submission
    form.addEventListener('submit', async function(e) {
        e.preventDefault();

        if (!captchaVerified) {
            Swal.fire({
                icon: 'warning',
                title: 'Verification Required',
                text: 'Please complete the CAPTCHA verification first.',
                confirmButtonColor: '#f0ad4e'
            });
            verifyCaptchaBtn.click(); // Show CAPTCHA challenge
            return;
        }

        const submitBtn = document.getElementById('submitBtn');
        const originalText = submitBtn.innerHTML;
        
        // Prevent double submission
        if (this.classList.contains('form-submitting')) {
            return;
        }

        // Add submitting state
        this.classList.add('form-submitting');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
        submitBtn.disabled = true;

        const formData = new FormData(this);
        
        // Add CAPTCHA verification to form data
        formData.append('captcha_verified', captchaVerified);

        try {
            const response = await fetch('process/process_form.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: result.message,
                    confirmButtonColor: '#075aae',
                    confirmButtonText: 'Great!'
                });
                
                // Reset form but KEEP CAPTCHA verified state
                this.reset();
                
                // ✅ Restart the auto-reset timer after successful submission
                startAutoResetTimer();
                
                // Keep the submit button enabled since CAPTCHA is still verified
                submitBtn.disabled = false;
                
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: result.message,
                    confirmButtonColor: '#dc3545'
                });
            }
        } catch (error) {
            console.error(error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred while sending your message. Please try again.',
                confirmButtonColor: '#dc3545'
            });
        } finally {
            // Remove submitting state
            this.classList.remove('form-submitting');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = !captchaVerified;
        }
    });

    // ✅ Reset CAPTCHA after successful form submission OR auto-reset
    function resetCaptcha() {
        captchaVerified = false;
        verifyCaptchaBtn.innerHTML = '<i class="fas fa-robot"></i> Verify if you\'re not a robot';
        verifyCaptchaBtn.style.background = '#075aae';
        verifyCaptchaBtn.disabled = false;
        captchaChallenge.style.display = 'none';
        submitBtn.disabled = true;
        
        // Clear auto-reset timer
        if (autoResetTimer) {
            clearTimeout(autoResetTimer);
            autoResetTimer = null;
        }
    }

    // Initialize CAPTCHA system
    initCaptcha();
});
    </script>
</body>
</html>