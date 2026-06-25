<?php
include 'conn.php'; // Make sure this file connects to your DB

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $message = trim($_POST["message"]);
    $email = trim($_POST["email"]);
    $rating = (int) $_POST["rating"];

    // Simple validation
    if (!empty($name) && !empty($message) && $rating >= 1 && $rating <= 5) {
        $stmt = $conn->prepare("INSERT INTO testimonials (name, message,email, rating, created_at) VALUES (?, ?,?, ?, NOW())");
        $stmt->bind_param("sssi", $name, $message,$email, $rating);
        if ($stmt->execute()) {
            echo "<script>alert('Thank you! Your testimonial has been submitted.'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Error submitting testimonial. Please try again.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Please fill in all required fields.'); window.history.back();</script>";
    }
}
?>
