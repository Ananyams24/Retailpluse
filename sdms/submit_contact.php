<?php
include 'conn.php'; // DB connection

// Enable error reporting (optional in development)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $message = trim($_POST['message']);

    // Sanitize input
    $name    = filter_var($name, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $email   = filter_var($email, FILTER_SANITIZE_EMAIL);
    $message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');

    // Save to database
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("sss", $name, $email, $message);
    $db_saved = $stmt->execute();
    $stmt->close();

    // ✅ Show success or error message directly
    if ($db_saved) {
        $response = "<div style='
                        margin:50px auto;
                        max-width:600px;
                        padding:20px;
                        border-radius:10px;
                        background:#d4edda;
                        color:#155724;
                        border:1px solid #c3e6cb;
                        text-align:center;
                        font-family:Arial, sans-serif;
                    '>
                        ✅ Thank you, <strong>$name</strong>!<br>
                        Your message has been sent successfully.<br>
                        Our team will reach you as soon as possible.
                        <br><br>
                        
                        <a href='contact.php' style='color:#0c5460; text-decoration:none; font-weight:bold;'>← Go Back</a>
                    </div>";
    } else {
        $response = "<div style='
                        margin:50px auto;
                        max-width:600px;
                        padding:20px;
                        border-radius:10px;
                        background:#f8d7da;
                        color:#721c24;
                        border:1px solid #f5c6cb;
                        text-align:center;
                        font-family:Arial, sans-serif;
                    '>
                        ❌ Sorry, there was a problem sending your message.<br>
                        Please try again later.
                        <br><br>
                        <a href='contact.php' style='color:#721c24; text-decoration:none; font-weight:bold;'>← Go Back</a>
                    </div>";
    }

    echo $response;
    exit;

} else {
    header("Location: contact.php");
    exit;
}
