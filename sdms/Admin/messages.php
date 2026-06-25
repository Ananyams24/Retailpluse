<?php
include '../conn.php';

// Count unread messages for the badge
$unread_result = $conn->query("SELECT COUNT(*) AS unread_count FROM contact_messages WHERE is_read = 0");
$unread_data = $unread_result->fetch_assoc();
$unread_count = $unread_data['unread_count'];

// Fetch all messages
$result = $conn->query("SELECT * FROM contact_messages ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Messages - Admin</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet" />

    <style>
        body {
            font-size: 15px;
            background-color: #f9f9f9;
        }

        .chat-icon-wrapper {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: color 0.3s ease, filter 0.3s ease;
            color: #25D366;
            font-size: 24px;
        }

        .chat-icon-wrapper:hover {
            color: #128C4A;
            filter: drop-shadow(0 0 4px #128C4A);
        }

        .message-badge {
            position: absolute;
            top: -6px;
            right: -6px;
            min-width: 18px;
            height: 18px;
            padding: 0 6px;
            background-color: #E53935;
            color: white;
            font-weight: 700;
            font-size: 12px;
            line-height: 18px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 0 4px rgba(0,0,0,0.3);
            animation: pulseBadge 1.8s infinite ease-in-out;
            user-select: none;
            pointer-events: none;
        }

        @keyframes pulseBadge {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 0 6px rgba(229, 57, 53, 0.7);
            }
            50% {
                transform: scale(1.15);
                box-shadow: 0 0 12px rgba(229, 57, 53, 1);
            }
        }

        .compact-container {
            max-width: 700px;
            margin-top: 40px;
            margin-bottom: 40px;
        }

        .message-item {
            background-color: #fff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            margin-bottom: 10px;
            padding: 12px 16px;
            transition: background-color 0.2s ease;
            cursor: pointer;
        }

        .message-item:hover {
            background-color: #f1f1f1;
        }

        .message-title {
            font-weight: 500;
            margin: 0;
        }

        .message-meta {
            font-size: 13px;
            color: #888;
        }

        .badge-new {
            background-color:rgba(223, 245, 114, 0.83);
            font-size: 12px;
        }

        h2 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 25px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <!-- <a class="navbar-brand" href="home.php">Back to Admin Panel</a> -->
       <a href="home.php" class="btn btn-outline-primary rounded-pill px-4 py-2 mt-3 shadow-sm">
            <i class="fas fa-arrow-left mr-2"></i> Back to Admin Panel
        </a>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link chat-icon-wrapper" href="messages.php" title="View Messages">
                    <i class="fas fa-comments"></i>
                    <?php if ($unread_count > 0): ?>
                        <span class="message-badge"><?= $unread_count > 99 ? '99+' : $unread_count ?></span>
                    <?php endif; ?>
                </a>
            </li>
        </ul>
    </div>
</nav>

<div class="container compact-container">
    <h2>Customer Messages</h2>

    <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="message-item" onclick="window.location.href='message_view.php?id=<?= $row['id']; ?>'">
                <div class="d-flex justify-content-between align-items-center">
                    <p class="message-title mb-1"><?= htmlspecialchars($row['name']); ?></p>
                    <?php if (!$row['is_read']): ?>
                        <span class="badge badge-new">New</span>
                    <?php endif; ?>
                    
                </div>
                <p class="message-meta mb-0"><?= date("M d, Y - h:i A", strtotime($row['created_at'] ?? 'now')) ?></p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-info">No messages found.</div>
    <?php endif; ?>
</div>
</body>
</html>
