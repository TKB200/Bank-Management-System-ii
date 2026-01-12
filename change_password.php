<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once 'db_config.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (password_verify($current, $user['password'])) {
        if ($new === $confirm) {
            $hashed = password_hash($new, PASSWORD_DEFAULT);
            $update = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $update->execute([$hashed, $_SESSION['user_id']]);
            $message = "Password updated successfully!";
        } else {
            $error = "New passwords do not match!";
        }
    } else {
        $error = "Current password is incorrect!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Change Password - Sky Bank Limited</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .form-container {
            width: 400px;
            margin: 50px auto;
            border: 1px solid var(--border-color);
            padding: 20px;
            background: #fff;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <img src="https://cdn-icons-png.flaticon.com/512/2830/2830284.png" alt="Bank Logo">
            <h2>Sky Bank Limited</h2>
        </div>
        <ul class="nav-links">
            <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="employees.php"><i class="fas fa-users"></i> Employee Queries</a></li>
            <li><a href="accounts.php"><i class="fas fa-file-invoice-dollar"></i> Accounts Queries</a></li>
            <li><a href="balance.php"><i class="fas fa-wallet"></i> Balance Record</a></li>
            <li><a href="profile.php"><i class="fas fa-user-circle"></i> Account Profile</a></li>
            <li class="active"><a href="change_password.php"><i class="fas fa-key"></i> Change Password</a></li>
            <li style="margin-top: 20px;"><a href="logout.php"><i class="fas fa-power-off"></i> Log Out</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <span><i class="fas fa-key"></i> Change Password</span>
        </div>

        <div class="form-container">
            <h3 style="margin-bottom: 20px; color: var(--primary-blue);">Update Your Security</h3>

            <?php if ($message): ?>
                <div
                    style="color: green; background: #dfd; padding: 10px; border: 1px solid green; margin-bottom: 15px; font-size: 0.85rem;">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div
                    style="color: red; background: #fdd; padding: 10px; border: 1px solid red; margin-bottom: 15px; font-size: 0.85rem;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" name="current_password" required>
                </div>
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" required>
                </div>
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="confirm_password" required>
                </div>
                <button type="submit" class="login-btn">UPDATE PASSWORD</button>
            </form>
        </div>
    </div>
</body>

</html>