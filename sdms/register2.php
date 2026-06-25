<?php
session_start();
include('conn.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $owner_name = trim($_POST['owner_name']);
  $shop_name = trim($_POST['shop_name']);
  $email = trim($_POST['email']);
  $phone_number = trim($_POST['phone_number']);
  $password = trim($_POST['password']);
  $confirm_password = trim($_POST['confirm_password']);

  $errors = [];

  // Validations
  if (empty($owner_name) || empty($shop_name) || empty($email) || empty($phone_number) || empty($password) || empty($confirm_password)) {
    $errors[] = "All fields are required.";
  }

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email format.";
  }

  if (!is_numeric($phone_number)) {
    $errors[] = "Phone number must be numeric.";
  }

  if ($password !== $confirm_password) {
    $errors[] = "Passwords do not match.";
  }

  if (strlen($password) < 6) {
    $errors[] = "Password must be at least 6 characters.";
  }

  if (empty($errors)) {
    
    $hashed_password = md5($password);

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO shop_owners (owner_name, shop_name, email, phone_number, password, status) VALUES (?, ?, ?, ?, ?, 'pending')");
    $stmt->bind_param("sssss", $owner_name, $shop_name, $email, $phone_number, $hashed_password);

    if ($stmt->execute()) {
      $_SESSION['success_message'] = "Registration successful! Waiting for approval.";
      header("Location: register.php");
      exit();
    } else {
      $errors[] = "Something went wrong. Please try again.";
    }

    $stmt->close();
  }

  $_SESSION['error_messages'] = $errors;
  header("Location: register.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Shop Owner Registration</title>
  <link rel="stylesheet" href="css/register.css" />
</head>

<body>
  <div class="container">
    <div class="title">Registration</div>
    <div class="content">

      <!-- Display Success or Error Messages -->
      <?php
      if (isset($_SESSION['error_messages']) && !empty($_SESSION['error_messages'])) {
        echo '<div class="alert alert-danger">';
        foreach ($_SESSION['error_messages'] as $error) {
          echo "<p>$error</p>";
        }
        echo '</div>';
        unset($_SESSION['error_messages']);
      }

      if (isset($_SESSION['success_message'])) {
        echo '<div class="alert alert-success">' . $_SESSION['success_message'] . '</div>';
        unset($_SESSION['success_message']);
      }
      ?>

      <!-- Registration Form -->
      <form action="register.php" method="POST">
        <div class="user-details">
          <div class="input-box">
            <span class="details">Shop Owner Name</span>
            <input type="text" name="owner_name" placeholder="Enter your shop owner name" required />
          </div>
          <div class="input-box">
            <span class="details">Shop Name</span>
            <input type="text" name="shop_name" placeholder="Enter your Shop Name" required />
          </div>
          <div class="input-box">
            <span class="details">Email</span>
            <input type="text" name="email" placeholder="Enter your email" required />
          </div>
          <div class="input-box">
            <span class="details">Phone Number</span>
            <input type="text" name="phone_number" placeholder="Enter your number" required />
          </div>
          <div class="input-box">
            <span class="details">Password</span>
            <input type="password" name="password" placeholder="Enter your password" required />
          </div>
          <div class="input-box">
            <span class="details">Confirm Password</span>
            <input type="password" name="confirm_password" placeholder="Confirm your password" required />
          </div>
        </div>
        <div class="button">
          <input type="submit" value="Register" />
        </div>
      </form>
    </div>
  </div>
</body>

</html>