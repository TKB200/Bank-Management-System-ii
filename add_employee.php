<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
require_once 'db_config.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $gender = $_POST['gender'];
    $role = 'employee';
    $status = 'active';

    // Check if username exists
    $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $check->execute([$username]);
    if ($check->fetch()) {
        $error = "Username already exists!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (full_name, username, password, gender, role, status) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$full_name, $username, $password, $gender, $role, $status])) {
            $message = "Employee added successfully!";
        } else {
            $error = "Failed to add employee.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Employee - Sky Bank Limited</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .form-card {
            max-width: 600px;
            margin: 30px auto;
            border: 1px solid var(--border-color);
            background: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .form-header {
            background: var(--primary-blue);
            color: white;
            padding: 12px 20px;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .form-body {
            padding: 25px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            outline: none;
        }

        .form-group input:focus {
            border-color: var(--primary-blue);
        }

        .btn-group {
            margin-top: 10px;
            display: flex;
            gap: 10px;
        }

        .save-btn {
            background: #008a45;
            color: white;
            padding: 10px 25px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }

        .back-btn {
            background: #666;
            color: white;
            padding: 10px 25px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
        }

        .save-btn:hover {
            background: #00753b;
        }

        .back-btn:hover {
            background: #555;
        }

        .alert {
            padding: 10px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            font-size: 0.9rem;
        }

        .alert-success {
            background: #dff0d8;
            color: #3c763d;
            border: 1px solid #d6e9c6;
        }

        .alert-error {
            background: #f2dede;
            color: #a94442;
            border: 1px solid #ebccd1;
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
            <li class="active"><a href="employees.php"><i class="fas fa-users"></i> Employee Queries</a></li>
            <li><a href="accounts.php"><i class="fas fa-file-invoice-dollar"></i> Accounts Queries</a></li>
            <li><a href="balance.php"><i class="fas fa-wallet"></i> Balance Record</a></li>
            <li><a href="profile.php"><i class="fas fa-user-circle"></i> Account Profile</a></li>
            <li><a href="logout.php"><i class="fas fa-power-off"></i> Log Out</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <span><i class="fas fa-user-plus"></i> Add New Employee</span>
        </div>

        <div class="form-card">
            <div class="form-header">
                <span>Employee Registration Form</span>
                <i class="fas fa-edit"></i>
            </div>
            <div class="form-body">
                <?php if ($message): ?>
                    <div class="alert alert-success"><i class="fas fa-check-circle"></i>
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-error"><i class="fas fa-exclamation-triangle"></i>
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label>Full Name</label>
                        <input type="text" name="full_name" required placeholder="Enter full name">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" required placeholder="Pick a username">
                        </div>
                        <div class="form-group">
                            <label>Gender</label>
                            <select name="gender" required>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 25px;">
                        <label>Initial Password</label>
                        <input type="password" name="password" required placeholder="Assign a password">
                    </div>

                    <div class="btn-group">
                        <button type="submit" class="save-btn">SAVE EMPLOYEE</button>
                        <a href="employees.php" class="back-btn">CANCEL</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>