<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'dbconn.php';
require '../vendor/autoload.php'; // adjust path if needed

// ✅ Step 0: Handle CAPTCHA verification request (before form submission)
if (isset($_POST['verify_captcha'])) {
    // Simulate a simple CAPTCHA verification success
    $_SESSION['captcha_verified'] = true;

    echo json_encode([
        'success' => true,
        'message' => 'CAPTCHA verified successfully.'
    ]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // ✅ Check if CAPTCHA was verified
    if (empty($_SESSION['captcha_verified']) || $_SESSION['captcha_verified'] !== true) {
        echo json_encode([
            'success' => false,
            'message' => 'Please verify that you are not a robot before sending.'
        ]);
        exit;
    }

    // Sanitize user inputs
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));

    // ✅ Step 1: Save message to database
    $stmt = $conn->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $message);

    if ($stmt->execute()) {
        // ✅ Step 2: Send email notification to admin
        $adminMail = new PHPMailer(true);

        try {
            // SMTP setup
            $adminMail->isSMTP();
            $adminMail->Host = 'smtp.gmail.com';
            $adminMail->SMTPAuth = true;
            $adminMail->Username = 'hacknet395@gmail.com';
            $adminMail->Password = 'bczh fzeh yeuz eywv';
            $adminMail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $adminMail->Port = 587;

            // Email headers
            $adminMail->setFrom('hacknet395@gmail.com', 'St4nger Dev Website');
            $adminMail->addAddress('hacknet395@gmail.com', 'St4nger Admin');

            if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $adminMail->addReplyTo($email, $name);
            }

            // Email content
            $adminMail->CharSet = 'UTF-8';
            $adminMail->isHTML(true);
            $adminMail->Subject = "St4nger Dev - New Message: $subject";
            $adminMail->Body = "
                <h2>New Contact Message</h2>
                <p><strong>Name:</strong> {$name}</p>
                <p><strong>Email:</strong> {$email}</p>
                <p><strong>Subject:</strong> {$subject}</p>
                <p><strong>Message:</strong><br>" . nl2br($message) . "</p>
                <hr>
                <p><small>Sent on " . date('Y-m-d H:i:s') . "</small></p>
            ";

            $adminMail->send();

            // ✅ Step 3: Auto-reply to client
            $autoReplyMail = new PHPMailer(true);
            $autoReplyMail->isSMTP();
            $autoReplyMail->Host = 'smtp.gmail.com';
            $autoReplyMail->SMTPAuth = true;
            $autoReplyMail->Username = 'hacknet395@gmail.com';
            $autoReplyMail->Password = 'bczh fzeh yeuz eywv';
            $autoReplyMail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $autoReplyMail->Port = 587;

            $autoReplyMail->setFrom('hacknet395@gmail.com', 'St4nger Development Services');
            $autoReplyMail->addAddress($email, $name);
            $autoReplyMail->addReplyTo('clamihoy20@gmail.com', 'St4nger Support');

            $autoReplyMail->CharSet = 'UTF-8';
            $autoReplyMail->isHTML(true);
            $autoReplyMail->Subject = "Thank you for contacting St4nger Dev";
            $autoReplyMail->Body = "
                <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                    <div style='background: linear-gradient(135deg, #075aae, #054a8c); padding: 30px; text-align: center; color: white; border-radius: 10px 10px 0 0;'>
                        <h1 style='margin: 0; font-size: 28px;'>Thank You for Contacting Us!</h1>
                        <p style='margin: 10px 0 0 0; opacity: 0.9;'>St4nger Development Services</p>
                    </div>
                    
                    <div style='padding: 30px; background: #f8f9fa; border-radius: 0 0 10px 10px;'>
                        <p>Hello <strong>{$name}</strong>,</p>
                        <p>Thank you for reaching out to <strong>St4nger Development Services</strong>. We have successfully received your message and one of our team members will review it shortly.</p>
                        <div style='background: white; padding: 20px; border-radius: 8px; border-left: 4px solid #02CA02; margin: 20px 0;'>
                            <h3 style='color: #075aae; margin-top: 0;'>Message Summary:</h3>
                            <p><strong>Subject:</strong> {$subject}</p>
                            <p><strong>Your Message:</strong><br>" . nl2br($message) . "</p>
                        </div>
                        <p><strong>What happens next?</strong></p>
                        <ul style='color: #555;'>
                            <li>We typically respond within <strong>24 hours</strong> during business days</li>
                            <li>Our team will review your requirements carefully</li>
                            <li>We'll provide you with a personalized solution and quote</li>
                        </ul>
                        <p><strong>For urgent inquiries:</strong><br>
                        Phone: <a href='tel:09056152262' style='color: #075aae;'>09056152262</a><br>
                        Email: <a href='mailto:clamihoy20@gmail.com' style='color: #075aae;'>clamihoy20@gmail.com</a></p>
                        <div style='margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd;'>
                            <p style='margin-bottom: 5px;'><strong>Best regards,</strong></p>
                            <p style='margin: 0; color: #075aae; font-weight: bold;'>Charlie Amihoy Jr.</p>
                            <p style='margin: 0; font-size: 14px; color: #666;'>Lead Developer<br>St4nger Development Services</p>
                        </div>
                    </div>
                    <div style='text-align: center; padding: 20px; background: #2d3748; color: white; border-radius: 0 0 10px 10px; font-size: 12px;'>
                        <p style='margin: 0;'>© 2025 St4nger Development Services. All rights reserved.</p>
                        <p style='margin: 5px 0 0 0; opacity: 0.8;'>Cadawinonan, Dumaguete City, Negros Oriental</p>
                    </div>
                </div>
            ";

            $autoReplyMail->send();

            echo json_encode([
                'success' => true,
                'message' => 'Message sent successfully! Please check your message inbox.'
            ]);

            // ✅ Clear CAPTCHA after successful send
            unset($_SESSION['captcha_verified']);

        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Message saved, but email failed to send: ' . $e->getMessage()
            ]);
        }
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Database insert failed. Please try again.'
        ]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method.'
    ]);
}
?>
