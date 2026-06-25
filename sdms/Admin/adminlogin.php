<?php
session_start();
include('../conn.php');

// Redirect if already logged in
if (isset($_SESSION['admin_id'])) {
  header("Location: home.php");
  exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = trim($_POST['username']);
  $password = md5(trim($_POST['password']));

  $stmt = $conn->prepare("SELECT id, username, password FROM admin WHERE username = ?");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $stmt->store_result();

  if ($stmt->num_rows > 0) {
    $stmt->bind_result($id, $stored_username, $stored_password);
    $stmt->fetch();

    if ($password === $stored_password) {
      $_SESSION['admin_id'] = $id;
      $_SESSION['admin_username'] = $stored_username;
      header("Location: home.php");
      exit();
    } else {
      $_SESSION['error_message'] = "❌ Invalid password!";
    }
  } else {
    $_SESSION['error_message'] = "⚠️ No admin found with that username.";
  }

  $stmt->close();
  $conn->close();
  header("Location: adminlogin.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="../css/register.css" />
  <style>
    body {
       background: linear-gradient(to right, #dcae6eff, #d3e25eff),
              url('img/retail-bg.jpg') no-repeat center center/cover;
      font-family: 'Poppins', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .container {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
      width: 400px;
      padding: 2rem;
      animation: fadeIn 0.5s ease-in-out;
    }

    .title {
      font-size: 1.9rem;
      font-weight: 700;
      text-align: center;
      margin-bottom: 1.5rem;
      color: #333;
    }

    .input-box {
      position: relative;
      margin-bottom: 20px;
    }

    .input-box span.details {
      display: block;
      font-weight: 500;
      margin-bottom: 5px;
      color: #555;
    }

    .input-box input {
      width: 100%;
      padding: 10px 40px 10px 12px;
      border-radius: 6px;
      border: 1.5px solid #ccc;
      font-size: 1rem;
      outline: none;
      transition: 0.3s;
    }

    .input-box input:focus {
      border-color: #007bff;
      box-shadow: 0 0 6px rgba(0, 123, 255, 0.3);
    }

    .toggle-password {
      position: absolute;
      right: 12px;
      top: 37px;
      cursor: pointer;
      color: #777;
      font-size: 1.2rem;
    }

    .button {
      margin-top: 10px;
    }

    .button input[type="submit"] {
      background: linear-gradient(135deg, #007bff, #0056b3);
      border: none;
      color: white;
      font-weight: 600;
      padding: 12px;
      width: 100%;
      font-size: 1.1rem;
      border-radius: 6px;
      cursor: pointer;
      transition: 0.3s;
    }

    .button input[type="submit"]:hover {
      background: #0056b3;
      transform: translateY(-2px);
    }

    /* Popup Modal */
    .modal {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      display: flex;
      justify-content: center;
      align-items: center;
      background: rgba(0,0,0,0.6);
      visibility: hidden;
      opacity: 0;
      transition: 0.3s;
      z-index: 9999;
    }

    .modal.show {
      visibility: visible;
      opacity: 1;
    }

    .modal-content {
      background: #fff;
      padding: 1.5rem 2rem;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.3);
      text-align: center;
      max-width: 350px;
      animation: popIn 0.4s ease;
    }

    .modal-content h3 {
      margin: 0 0 10px;
      color: #dc3545;
      font-size: 1.2rem;
    }

    .modal-content button {
      background: #dc3545;
      color: #fff;
      border: none;
      padding: 8px 16px;
      border-radius: 5px;
      margin-top: 10px;
      cursor: pointer;
      font-weight: 600;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: scale(0.95); }
      to { opacity: 1; transform: scale(1); }
    }

    @keyframes popIn {
      from { transform: scale(0.8); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="title">Admin Login</div>

    <form action="adminlogin.php" method="POST" autocomplete="off">
      <div class="input-box">
        <span class="details">Username</span>
        <input type="text" name="username" placeholder="Enter your username" required autofocus />
      </div>

      <div class="input-box">
        <span class="details">Password</span>
        <input type="password" id="password" name="password" placeholder="Enter your password" required />
        <i class="fas fa-eye toggle-password" onclick="togglePassword('password', this)"></i>
      </div>

      <div class="button">
        <input type="submit" value="Login" />
      </div>
    </form>
  </div>

  <!-- Error Popup -->
  <?php if (isset($_SESSION['error_message'])): ?>
    <div class="modal show" id="errorModal">
      <div class="modal-content">
        <h3><?php echo htmlspecialchars($_SESSION['error_message']); ?></h3>
        <button onclick="closeModal()">OK</button>
      </div>
    </div>
    <?php unset($_SESSION['error_message']); ?>
  <?php endif; ?>

  <script>
    function togglePassword(fieldId, icon) {
      const field = document.getElementById(fieldId);
      if (field.type === "password") {
        field.type = "text";
        icon.classList.replace("fa-eye", "fa-eye-slash");
      } else {
        field.type = "password";
        icon.classList.replace("fa-eye-slash", "fa-eye");
      }
    }

    function closeModal() {
      document.getElementById("errorModal").classList.remove("show");
    }
  </script>
</body>
</html>
