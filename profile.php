<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once 'db_config.php';

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Profile - Sky Bank Limited</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .profile-container {
            padding: 40px;
            display: flex;
            gap: 40px;
        }

        .profile-card {
            border: 1px solid var(--border-color);
            background: #f9f9f9;
            padding: 20px;
            width: 300px;
            text-align: center;
        }

        .profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 5px solid white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .details-card {
            flex-grow: 1;
            border: 1px solid var(--border-color);
            padding: 20px;
        }

        .detail-row {
            display: flex;
            margin-bottom: 15px;
            border-bottom: 1px dotted #ccc;
            padding-bottom: 5px;
        }

        .detail-label {
            width: 150px;
            font-weight: bold;
            color: #555;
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
            <li class="active"><a href="profile.php"><i class="fas fa-user-circle"></i> Account Profile</a></li>
            <li><a href="change_password.php"><i class="fas fa-key"></i> Change Password</a></li>
            <li style="margin-top: 20px;"><a href="logout.php"><i class="fas fa-power-off"></i> Log Out</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <span><i class="fas fa-user-circle"></i> Account Profile</span>
        </div>

        <div class="profile-container">
            <div class="profile-card">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" class="profile-img" alt="User">
                <h3>
                    <?php echo htmlspecialchars($user['full_name']); ?>
                </h3>
                <p style="color: #666; margin-top: 5px;">
                    <?php echo strtoupper($user['role']); ?>
                </p>
                <button class="action-btn" style="margin-top: 20px; width: 100%;">Upload Photo</button>
            </div>

            <div class="details-card">
                <h2 style="margin-bottom: 20px; color: var(--primary-blue);">Personal Information</h2>
                <div class="detail-row">
                    <span class="detail-label">Full Name:</span>
                    <span>
                        <?php echo htmlspecialchars($user['full_name']); ?>
                    </span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Username:</span>
                    <span>@
                        <?php echo htmlspecialchars($user['username']); ?>
                    </span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Gender:</span>
                    <span>
                        <?php echo ucfirst($user['gender']); ?>
                    </span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Account Status:</span>
                    <span style="color: green; font-weight: bold;">
                        <?php echo strtoupper($user['status']); ?>
                    </span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Join Date:</span>
                    <span>
                        <?php echo $user['created_at']; ?>
                    </span>
                </div>

                <button class="action-btn" style="margin-top: 20px;">Edit Profile Details</button>
            </div>
        </div>
    </div>
</body>

</html>