<?php
include("../conn.php");

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

if (!empty($q)) {
    try {
        $stmt = $conn->prepare("SELECT id, name FROM categories WHERE name LIKE ?");
        if (!$stmt) {
            throw new Exception("Database query preparation failed: " . $conn->error);
        }

        $searchTerm = "%{$q}%";
        $stmt->bind_param("s", $searchTerm);
        $stmt->execute();
        $result = $stmt->get_result();

        $categories = [];
        while ($row = $result->fetch_assoc()) {
            $categories[] = "<div class='combo-item' data-category='" . htmlspecialchars($row['name']) . "'>" . htmlspecialchars($row['name']) . "</div>";
        }

        echo !empty($categories) ? implode("", $categories) : "<div class='combo-item'>No results found</div>";
    } catch (Exception $e) {
        echo "<div class='combo-item'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
} else {
    echo "<div class='combo-item'>Enter a search term...</div>";
}
?>