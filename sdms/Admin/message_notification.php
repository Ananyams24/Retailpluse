<?php
include '../conn.php';

// Count unread messages
$unread_result = $conn->query("SELECT COUNT(*) AS unread_count FROM contact_messages WHERE is_read = 0");
$unread_data = $unread_result->fetch_assoc();
$unread_count = $unread_data['unread_count'];
?>

<style>
    .chat-icon-wrapper {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        /* No background or border-radius */
        transition: color 0.3s ease, filter 0.3s ease;
        color: #25D366; /* WhatsApp green for icon */
        font-size: 24px;
    }

    .chat-icon-wrapper:hover {
        color: #128C4A; /* Darker green on hover */
        filter: drop-shadow(0 0 4px #128C4A);
    }

    /* Badge for unread count */
    .message-badge {
        position: absolute;
        top: -6px;
        right: -6px;
        min-width: 18px;
        height: 18px;
        padding: 0 6px;
        background-color: #E53935; /* Red */
        color: white;
        font-weight: 700;
        font-size: 12px;
        line-height: 18px;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 0 4px rgba(0,0,0,0.3);
        animation: pulseBadge 1.8s infinite ease-in-out;
        user-select: none;
        pointer-events: none; /* So clicks pass through badge */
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
</style>

<li class="nav-item" style="list-style: none;">
    <a class="nav-link chat-icon-wrapper" href="messages.php" title="View Messages" aria-label="View Messages">
        <i class="fas fa-comments"></i>
        <?php if ($unread_count > 0): ?>
            <span class="message-badge"><?= $unread_count > 99 ? '99+' : $unread_count ?></span>
        <?php endif; ?>
    </a>
</li>
