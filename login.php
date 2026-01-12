<?php
session_start();
require_once 'db_config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sky Bank Limited - Login</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body style="display: block; background: #c0c0c0;">
    <div class="login-container">
        <div class="login-header">
            <i class="fas fa-university"></i> Sky Bank Limited - System Login
        </div>
        <div class="login-form">
            <div style="text-align: center; margin-bottom: 20px;">
                <img src="https://cdn-icons-png.flaticon.com/512/2830/2830284.png" width="80" alt="Bank Logo">
                <h3 style="margin-top: 10px; color: var(--primary-blue);">Authorized Personnel Only</h3>
            </div>

            <?php if ($error): ?>
                <div
                    style="color: red; background: #fee; padding: 10px; border: 1px solid red; margin-bottom: 15px; font-size: 0.85rem;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <div style="position: relative;">
                        <i class="fas fa-user" style="position: absolute; left: 10px; top: 10px; color: #888;"></i>
                        <input type="text" name="username" required style="padding-left: 35px;">
                    </div>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <div style="position: relative;">
                        <i class="fas fa-lock" style="position: absolute; left: 10px; top: 10px; color: #888;"></i>
                        <input type="password" name="password" required style="padding-left: 35px;">
                    </div>
                </div>
                <button type="submit" class="login-btn">LOGIN TO SYSTEM</button>
            </form>
            <div style="margin-top: 20px; text-align: center; font-size: 0.75rem; color: #666;">
                © 2026 Sky Bank Limited. All Rights Reserved.
            </div>
        </div>
    </div>
</body>

</html>