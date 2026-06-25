<?php
include("../conn.php");

// Check if the request method is POST and the edit_id is set
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit_id'])) {
    // Sanitize and validate input data
    $id = intval($_POST['edit_id']); // Ensure ID is an integer
    $name = trim($_POST['edit_name']);
    $description = trim($_POST['edit_description']);
    $visible = $_POST['edit_visible'];

    // Prepare the SQL statement to prevent SQL injection
    $stmt = $conn->prepare("UPDATE categories SET name=?, description=?, visible=? WHERE id=?");
    if ($stmt) {
        // Bind parameters
        $stmt->bind_param("sssi", $name, $description, $visible, $id);

        // Execute the statement and check for success
        if ($stmt->execute()) {
            // Redirect to manage_category.php with a success message
            header("Location: manage_category.php?message=Category updated successfully");
        } else {
            // Redirect to manage_category.php with an error message
            header("Location: manage_category.php?message=Error updating category");
        }

        // Close the statement
        $stmt->close();
    } else {
        // Handle error in preparing the statement
        header("Location: manage_category.php?message=Error preparing statement");
    }
    exit();
} else {
    // Redirect if accessed directly without POST data
    header("Location: manage_category.php?message=Invalid request");
    exit();
}
?>
