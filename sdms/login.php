<?php
session_start();
include('conn.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error_messages'] = ["Invalid email format."];
        header("Location: login.php");
        exit();
    }

    $email = trim($_POST['email']);
    $password = md5(trim($_POST['password'])); // MD5 hash

    $stmt = $conn->prepare("SELECT id, owner_name, password, status FROM shop_owners WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $owner_name, $hashed_password, $status);
        $stmt->fetch();

        if ($hashed_password === $password) {
            if ($status == 'approved') {
                $_SESSION['shop_owner_id'] = $id;
                $_SESSION['shop_owner_name'] = $owner_name;

                $stmt->close();
                $conn->close();
                header("Location: index.php");
                exit();
            } elseif ($status == 'pending') {
                $_SESSION['error_messages'] = ["Your account is pending approval. Please wait for admin approval."];
            } else {
                $_SESSION['error_messages'] = ["Your account has been rejected. Contact support for assistance."];
            }
        } else {
            $_SESSION['error_messages'] = ["Invalid email or password."];
        }
    } else {
        $_SESSION['error_messages'] = ["Invalid email or password."];
    }

    $stmt->close();
    $conn->close();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Shop Owner Login</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="css/register.css" />

  <style>
  body {
  margin: 0;
  padding: 0;
  height: 100vh;
  font-family: 'Poppins', sans-serif;
  display: flex;
  justify-content: center;
  align-items: center;
  background: linear-gradient(to right, #ffecd2, #fcb69f),
              url('img/retail-bg.jpg') no-repeat center center/cover;
  background-blend-mode: overlay;
}

/* Login card */
.container {
  background: rgba(255, 255, 255, 0.9);
  backdrop-filter: blur(12px);
  border-radius: 15px;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
  width: 400px;
  padding: 2rem 2.5rem;
  animation: fadeIn 0.6s ease-in-out;
}

.title {
  font-size: 1.9rem;
  font-weight: 700;
  text-align: center;
  margin-bottom: 1.8rem;
  color: #333;
}

/* Inputs */
.input-box {
  position: relative;
  margin-bottom: 22px;
}

.input-box input {
  width: 100%;
  padding: 12px 45px 12px 15px;
  border-radius: 8px;
  border: 1.5px solid #ccc;
  font-size: 1rem;
  outline: none;
  transition: all 0.3s ease;
}

.input-box input:focus {
  border-color: #ff7f50;
  box-shadow: 0 0 8px rgba(255, 127, 80, 0.4);
}

.toggle-password {
  position: absolute;
  right: 15px;
  top: 50%;
  transform: translateY(-50%);
  cursor: pointer;
  color: #777;
  font-size: 1.2rem;
}

/* Button */
.button input {
  background: linear-gradient(135deg, #ff7f50, #ff5722);
  border: none;
  color: white;
  font-weight: 600;
  padding: 12px;
  width: 100%;
  font-size: 1.1rem;
  border-radius: 8px;
  cursor: pointer;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.button input:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 15px rgba(255, 87, 34, 0.4);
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

/* Error alert */
.alert {
  font-size: 0.9rem;
  padding: 0.7rem 1rem;
  margin-bottom: 1rem;
  border-radius: 6px;
  color: #721c24;
  background-color: #f8d7da;
  border: 1px solid #f5c6cb;
  animation: shake 0.3s ease;
}

/* Animations */
@keyframes fadeIn {
  from { opacity: 0; transform: scale(0.95); }
  to { opacity: 1; transform: scale(1); }
}

@keyframes shake {
  0%, 100% { transform: translateX(0); }
  25% { transform: translateX(-5px); }
  50% { transform: translateX(5px); }
  75% { transform: translateX(-5px); }
}
  </style>
</head>

<body>
  <div class="container">
    <div class="title">Shop Owner Login</div>

    <?php if (isset($_SESSION['error_messages']) && !empty($_SESSION['error_messages'])): ?>
      <div class="alert">
        <?php
          foreach ($_SESSION['error_messages'] as $error) {
            echo "<p>" . htmlspecialchars($error) . "</p>";
          }
          unset($_SESSION['error_messages']);
        ?>
      </div>
    <?php endif; ?>

    <form action="login.php" method="POST" autocomplete="off">
      <div class="input-box">
        <span class="details">Email</span>
        <input type="email" name="email" placeholder="Enter your email" required autofocus />
      </div>

      <div class="input-box">
        <span class="details">Password</span>
        <input type="password" id="password" name="password" placeholder="Enter your password" required />
        <i class="fas fa-eye toggle-password" onclick="togglePassword('password', this)"></i>
      </div>

      <div class="button">
        <input type="submit" value="Login" />
      </div>

      <div class="signup-link">
        Not a member? <a href="register.php">Signup now</a>
      </div>
    </form>
  </div>

  <script>
    function togglePassword(fieldId, icon) {
      const field = document.getElementById(fieldId);
      if (field.type === "password") {
        field.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
      } else {
        field.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
      }
    }
  </script>
</body>
</html>
