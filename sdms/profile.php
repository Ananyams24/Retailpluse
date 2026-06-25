<?php
session_start();
include 'conn.php';

if (!isset($_SESSION['shop_owner_id'])) {
    header("Location: login.php");
    exit();
}

$shop_owner_id = $_SESSION['shop_owner_id'];
$update_msg = '';
$update_class = '';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $owner_name = trim($_POST['owner_name']);
    $shop_name = trim($_POST['shop_name']);
    $phone_number = trim($_POST['phone_number']);
    $address = trim($_POST['address']);

    $stmt = $conn->prepare("UPDATE shop_owners SET owner_name=?, shop_name=?, phone_number=?, address=? WHERE id=?");
    $stmt->bind_param("ssssi", $owner_name, $shop_name, $phone_number, $address, $shop_owner_id);

    if ($stmt->execute()) {
        $update_msg = "✅ Profile updated successfully!";
        $update_class = "alert-success";
    } else {
        $update_msg = "❌ Error updating profile. Please try again.";
        $update_class = "alert-danger";
    }
    $stmt->close();
}

// Fetch current details
$stmt = $conn->prepare("SELECT * FROM shop_owners WHERE id = ?");
$stmt->bind_param("i", $shop_owner_id);
$stmt->execute();
$result = $stmt->get_result();
$shop_owner = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Profile</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <style>
    body {
        background: linear-gradient(135deg, #fdfbfb, #ebedee);
        font-family: 'Segoe UI', sans-serif;
    }
    .profile-container {
        max-width: 900px;
        margin: 40px auto;
    }
    .profile-card {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        animation: fadeIn 0.7s ease;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .profile-header {
        background: linear-gradient(135deg, #4e73df, #1cc88a);
        color: white;
        padding: 40px 30px;
        text-align: center;
    }
    .profile-header h3 {
        margin: 10px 0 0;
        font-weight: 600;
    }
    .avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: #fff;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        font-weight: bold;
        color: #4e73df;
        box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    }
    .profile-body {
        padding: 30px;
    }
    .form-label {
        font-weight: 600;
        color: #555;
    }
    .form-control, textarea {
        border-radius: 10px;
        transition: 0.2s;
    }
    .form-control:focus {
        border-color: #4e73df;
        box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.2);
    }
    .btn-gradient {
        background: linear-gradient(135deg, #4e73df, #1cc88a);
        border: none;
        border-radius: 12px;
        font-weight: 600;
        transition: 0.3s;
        color: white;
    }
    .btn-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    }
    .btn-secondary {
        border-radius: 12px;
        font-weight: 600;
    }
  </style>
</head>
<body>

<div class="container profile-container">
    <div class="profile-card">
        <div class="profile-header">
            <div class="avatar">
                <?= isset($shop_owner['owner_name'][0]) ? strtoupper($shop_owner['owner_name'][0]) : "?" ?>
            </div>
            <h3><?= htmlspecialchars($shop_owner['owner_name']) ?></h3>
            <p><?= htmlspecialchars($shop_owner['shop_name']) ?></p>
        </div>
        <div class="profile-body">
            <?php if ($update_msg): ?>
                <div class="alert <?= $update_class ?> text-center"><?= $update_msg ?></div>
            <?php endif; ?>

            <form method="post" id="editForm" onsubmit="return validateForm()">
                <div class="row g-3">
                    <!-- Owner Name -->
                    <div class="col-md-6">
                        <label class="form-label">Owner Name</label>
                        <input type="text" name="owner_name" class="form-control"
                               value="<?= htmlspecialchars($shop_owner['owner_name']) ?>" 
                               pattern="[A-Za-z\s]{2,}" 
                               title="At least 2 letters, only alphabets and spaces allowed"
                               required>
                    </div>

                    <!-- Shop Name -->
                    <div class="col-md-6">
                        <label class="form-label">Shop Name</label>
                        <input type="text" name="shop_name" class="form-control"
                               value="<?= htmlspecialchars($shop_owner['shop_name']) ?>" 
                               pattern="[A-Za-z0-9\s]{2,}" 
                               title="At least 2 characters, letters, numbers and spaces allowed"
                               required>
                    </div>

                    <!-- Email (readonly, warning if someone tries to change via DevTools) -->
                    <div class="col-md-6">
                        <label class="form-label">Email Address</label>
                        <input type="email" id="email" class="form-control" 
                               value="<?= htmlspecialchars($shop_owner['email']) ?>" readonly>
                        <small id="emailWarning" class="text-danger ">
                            ⚠️ Email cannot be changed!
                        </small>
                    </div>

                    <!-- Phone Number -->
                    <div class="col-md-6">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone_number" class="form-control"
                               value="<?= htmlspecialchars($shop_owner['phone_number']) ?>" 
                               pattern="[0-9]{10}" maxlength="10"
                               title="Enter a valid 10-digit phone number"
                               required>
                    </div>

                    <!-- Address -->
                    <div class="col-12">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="3" required><?= htmlspecialchars($shop_owner['address']) ?></textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <button type="submit" class="btn btn-gradient px-4 py-2">💾 Save Changes</button>
                    <a href="index.php" class="btn btn-secondary px-4 py-2">🏠 Back to Home</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
<script>
function validateForm() {
    // Email protection
    let emailInput = document.getElementById("email");
    let emailWarning = document.getElementById("emailWarning");

    if (!emailInput.hasAttribute("readonly")) {
        emailWarning.classList.remove("d-none");
        alert("Email cannot be changed!");
        return false; // stop form submission
    }

    return true;
}
</script>
</html>
