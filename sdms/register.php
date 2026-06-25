<?php
session_start();
include('conn.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $ownerName = $_POST['owner_name'];
  $shopName = $_POST['shop_name'];
  $email = $_POST['email'];
  $phoneNumber = $_POST['phone_number'];
  $address = $_POST['address'];
  $password = $_POST['password'];
  $confirmPassword = $_POST['confirm_password'];

  $errorMessages = [];

  if (empty($ownerName)) $errorMessages[] = "Shop owner name is required.";
  if (empty($shopName)) $errorMessages[] = "Shop name is required.";
  if (empty($email)) $errorMessages[] = "Email is required.";
  elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errorMessages[] = "Invalid email format.";
  if (empty($phoneNumber)) $errorMessages[] = "Phone number is required.";
  if (empty($address)) $errorMessages[] = "Address is required.";
  if (empty($password)) $errorMessages[] = "Password is required.";
  if ($password !== $confirmPassword) $errorMessages[] = "Passwords do not match.";

  // Check if email already exists
  $stmt = $conn->prepare("SELECT id FROM shop_owners WHERE email = ?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $stmt->store_result();
  if ($stmt->num_rows > 0) $errorMessages[] = "Email already exists.";
  $stmt->close();

  if (empty($errorMessages)) {
    $passwordHash = md5($password);
    $stmt = $conn->prepare("INSERT INTO shop_owners (owner_name, shop_name, email, phone_number, address, password, status) VALUES (?, ?, ?, ?, ?, ?, 'approved')");
    $stmt->bind_param("ssssss", $ownerName, $shopName, $email, $phoneNumber, $address, $passwordHash);

    if ($stmt->execute()) {
      $_SESSION['success_message'] = "Registration successful! You can now login.";
      header("Location: login.php");
      exit();
    } else {
      $errorMessages[] = "Error during registration. Please try again.";
    }
    $stmt->close();
  }

  $conn->close();
  $_SESSION['error_messages'] = $errorMessages;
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
  <!-- Font Awesome for eye icon -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    .input-box {
      position: relative;
    }

    .toggle-password {
      position: absolute;
      right: 15px;
      top: 38px;
      cursor: pointer;
      color: #555;
    }

    /* Links */
.signup-link {
  margin-top: 1.5rem;
  text-align: center;
  font-size: 0.95rem;
  color: #555;
}

.signup-link a {
  color: #ff5722;
  font-weight: 600;
  text-decoration: none;
}

.signup-link a:hover {
  text-decoration: underline;
}
    /* .container {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
      width: 600px;
      padding: 2rem 2.5rem;
    } */
  </style>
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
    
    <!-- Shop Owner Name -->
    <div class="input-box">
      <span class="details">Shop Owner Name</span>
      <input type="text" name="owner_name" placeholder="Enter your shop owner name" 
             pattern="[A-Za-z\s]{3,}" 
             title="Only letters, minimum 3 characters" 
             required />
    </div>

    <!-- Shop Name -->
    <div class="input-box">
      <span class="details">Shop Name</span>
      <input type="text" name="shop_name" placeholder="Enter your Shop Name" 
             pattern="[A-Za-z0-9\s]{3,}" 
             title="Letters and numbers allowed, minimum 3 characters" 
             required />
    </div>

    <!-- Email -->
    <div class="input-box">
      <span class="details">Email</span>
      <input type="email" name="email" placeholder="Enter your email" 
             required />
    </div>

    <!-- Phone Number -->
    <div class="input-box">
      <span class="details">Phone Number</span>
      <input type="tel" name="phone_number" placeholder="Enter your number" 
             pattern="[0-9]{10}" 
             title="Enter a valid 10-digit phone number" 
             required />
    </div>

    <!-- Address -->
    <div class="input-box">
      <span class="details">Address</span>
      <input type="text" name="address" id="address" class="form-control" 
             placeholder="Enter your address"
             value="<?php echo isset($_POST['address']) ? $_POST['address'] : ''; ?>" 
             required />
    </div>

    <!-- Password Field with Eye Icon -->
    <div class="input-box">
      <span class="details">Password</span>
      <input type="password" name="password" id="password" 
             placeholder="Enter your password" 
             pattern=".{6,}" 
             title="Password must be at least 6 characters long" 
             required />
      <i class="fas fa-eye toggle-password" onclick="togglePassword('password', this)"></i>
    </div>

    <!-- Confirm Password Field with Eye Icon -->
    <div class="input-box">
      <span class="details">Confirm Password</span>
      <input type="password" name="confirm_password" id="confirm_password" 
             placeholder="Confirm your password" 
             required />
      <i class="fas fa-eye toggle-password" onclick="togglePassword('confirm_password', this)"></i>
    </div>
  </div>

  <div class="button">
    <input type="submit" value="Register" />
  </div>

  <div class="signup-link">
  Already have an account? <a href="login.php">Login now</a>
</div>

</form>
    </div>
  </div>

  <!-- Password Toggle Script -->
  <script>
  // Show/Hide Password
  function togglePassword(fieldId, icon) {
    const input = document.getElementById(fieldId);
    if (input.type === "password") {
      input.type = "text";
      icon.classList.remove("fa-eye");
      icon.classList.add("fa-eye-slash");
    } else {
      input.type = "password";
      icon.classList.remove("fa-eye-slash");
      icon.classList.add("fa-eye");
    }
  }

  // Check Confirm Password
  document.querySelector("form").addEventListener("submit", function(e) {
    const pass = document.getElementById("password").value;
    const confirmPass = document.getElementById("confirm_password").value;
    if (pass !== confirmPass) {
      alert("Passwords do not match!");
      e.preventDefault();
    }
  });
</script>
</body>

</html>