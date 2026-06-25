<?php
include '../conn.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Invalid message ID.";
    exit;
}

$id = intval($_GET['id']);

// Fetch the message
$result = $conn->query("SELECT * FROM contact_messages WHERE id = $id");

if (!$result || $result->num_rows === 0) {
    echo "Message not found.";
    exit;
}

// Mark as read
$conn->query("UPDATE contact_messages SET is_read = 1 WHERE id = $id");

$message = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Message Details</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet" />

    <style>
        body {
            background-color: #f8f9fa;
        }
        .message-card {
            max-width: 700px;
            margin: 40px auto;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            background-color: #ffffff;
        }
        .message-card h3 {
            font-weight: 600;
            margin-bottom: 20px;
        }
        .message-label {
            font-weight: 600;
            color: #555;
        }
        .back-btn {
            display: inline-block;
            margin-top: 30px;
        }
    </style>
</head>
<body>

<div class="message-card">
    <h3><i class="fas fa-user-circle text-primary mr-2"></i> <?= htmlspecialchars($message['name']) ?></h3>
    
    <p><span class="message-label">📧 Email:</span> <?= htmlspecialchars($message['email']) ?></p>
    <p><span class="message-label">🕒 Submitted at:</span> <?= htmlspecialchars($message['submitted_at']) ?></p>
    <hr>
    <p><span class="message-label">💬 Message:</span><br><?= nl2br(htmlspecialchars($message['message'])) ?></p>

    <a href="messages.php" class="btn btn-outline-primary rounded-pill px-4 py-2 shadow-sm back-btn">
        <i class="fas fa-arrow-left mr-2"></i> Back to Messages
    </a>
</div>

</body>
</html>
