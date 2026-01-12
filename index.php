<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once 'db_config.php';

// Fetch stats for dashboard
$male_employees = $pdo->query("SELECT COUNT(*) FROM users WHERE role='employee' AND gender='male'")->fetchColumn();
$female_employees = $pdo->query("SELECT COUNT(*) FROM users WHERE role='employee' AND gender='female'")->fetchColumn();
$active_employees = $pdo->query("SELECT COUNT(*) FROM users WHERE role='employee' AND status='active'")->fetchColumn();

$current_accounts = $pdo->query("SELECT COUNT(*) FROM accounts WHERE account_type='Current'")->fetchColumn();
$atm_accounts = $pdo->query("SELECT COUNT(*) FROM accounts WHERE account_type='ATM'")->fetchColumn();
$saving_accounts = $pdo->query("SELECT COUNT(*) FROM accounts WHERE account_type='Saving'")->fetchColumn();

$bank_balance = $pdo->query("SELECT SUM(balance) FROM accounts")->fetchColumn() ?: 0;
$deposit_balance = $pdo->query("SELECT SUM(amount) FROM transactions WHERE type='deposit'")->fetchColumn() ?: 0;
$withdraw_balance = $pdo->query("SELECT SUM(amount) FROM transactions WHERE type='withdraw'")->fetchColumn() ?: 0;

$profile_pic = 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png'; // Default
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sky Bank Limited - Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <img src="https://cdn-icons-png.flaticon.com/512/2830/2830284.png" alt="Bank Logo">
            <h2>Sky Bank Limited</h2>
        </div>

        <div class="menu-list-title">
            <i class="fas fa-list"></i> Menu List
        </div>

        <ul class="nav-links">
            <li class="active"><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="employees.php"><i class="fas fa-users"></i> Employee Queries</a></li>
            <li><a href="accounts.php"><i class="fas fa-file-invoice-dollar"></i> Accounts Queries</a></li>
            <li><a href="balance.php"><i class="fas fa-wallet"></i> Balance Record</a></li>
            <li><a href="profile.php"><i class="fas fa-user-circle"></i> Account Profile</a></li>
            <li><a href="change_password.php"><i class="fas fa-key"></i> Change Password</a></li>
            <li style="margin-top: 20px;"><a href="logout.php"><i class="fas fa-power-off"></i> Log Out</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <span><i class="fas fa-home"></i> Home</span>
            <div class="window-controls">
                <span><i class="fas fa-minus"></i></span>
                <span><i class="fas fa-square"></i></span>
                <span><a href="logout.php" style="color: inherit;"><i class="fas fa-times"></i></a></span>
            </div>
        </div>

        <div class="dashboard-container">
            <div class="welcome-box">
                <div style="display: flex; justify-content: center; align-items: center; gap: 20px;">
                    <span class="welcome-text">Hello, dear
                        <?php echo htmlspecialchars($_SESSION['full_name']); ?> !
                    </span>
                    <img src="https://cdn-icons-png.flaticon.com/512/2830/2830284.png" width="40" alt="Small Logo">
                </div>
            </div>

            <div class="stats-grid">
                <!-- Group 1: Employees -->
                <div class="stat-card">
                    <div class="card-body">
                        <img src="https://cdn-icons-png.flaticon.com/512/4140/4140037.png" class="card-icon" alt="Male">
                        <div class="card-info">
                            <div class="count">
                                <?php echo $male_employees; ?>
                            </div>
                            <div class="label">Male Employees</div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <span>View Details</span>
                        <i class="fas fa-cog"></i>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="card-body">
                        <img src="https://cdn-icons-png.flaticon.com/512/4140/4140047.png" class="card-icon"
                            alt="Female">
                        <div class="card-info">
                            <div class="count">
                                <?php echo $female_employees; ?>
                            </div>
                            <div class="label">Female Employees</div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <span>View Details</span>
                        <i class="fas fa-cog"></i>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="card-body">
                        <img src="https://cdn-icons-png.flaticon.com/512/1256/1256650.png" class="card-icon"
                            alt="Active">
                        <div class="card-info">
                            <div class="count">
                                <?php echo $active_employees; ?>
                            </div>
                            <div class="label">Active Employees</div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <span>View Details</span>
                        <i class="fas fa-cog"></i>
                    </div>
                </div>

                <!-- Group 2: Accounts -->
                <div class="stat-card">
                    <div class="card-body">
                        <img src="https://cdn-icons-png.flaticon.com/512/1570/1570917.png" class="card-icon"
                            alt="Current">
                        <div class="card-info">
                            <div class="count">
                                <?php echo $current_accounts; ?>
                            </div>
                            <div class="label">Current Accounts</div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <span>View Details</span>
                        <i class="fas fa-cog"></i>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="card-body">
                        <img src="https://cdn-icons-png.flaticon.com/512/2830/2830230.png" class="card-icon" alt="ATM">
                        <div class="card-info">
                            <div class="count">
                                <?php echo $atm_accounts; ?>
                            </div>
                            <div class="label">ATM Accounts</div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <span>View Details</span>
                        <i class="fas fa-cog"></i>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="card-body">
                        <img src="https://cdn-icons-png.flaticon.com/512/2953/2953361.png" class="card-icon"
                            alt="Saving">
                        <div class="card-info">
                            <div class="count">
                                <?php echo $saving_accounts; ?>
                            </div>
                            <div class="label">Saving Accounts</div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <span>View Details</span>
                        <i class="fas fa-cog"></i>
                    </div>
                </div>

                <!-- Group 3: Balances -->
                <div class="stat-card">
                    <div class="card-body">
                        <img src="https://cdn-icons-png.flaticon.com/512/2488/2488749.png" class="card-icon"
                            alt="Balance">
                        <div class="card-info">
                            <div class="count">
                                <?php echo number_format($bank_balance, 2); ?>
                            </div>
                            <div class="label">Bank Balance</div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <span>View Details</span>
                        <i class="fas fa-cog"></i>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="card-body">
                        <img src="https://cdn-icons-png.flaticon.com/512/550/550616.png" class="card-icon"
                            alt="Deposit">
                        <div class="card-info">
                            <div class="count">
                                <?php echo number_format($deposit_balance, 2); ?>
                            </div>
                            <div class="label">Deposit Balance</div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <span>View Details</span>
                        <i class="fas fa-cog"></i>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="card-body">
                        <img src="https://cdn-icons-png.flaticon.com/512/550/550624.png" class="card-icon"
                            alt="Withdraw">
                        <div class="card-info">
                            <div class="count">
                                <?php echo number_format($withdraw_balance, 2); ?>
                            </div>
                            <div class="label">Withdraw Balance</div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <span>View Details</span>
                        <i class="fas fa-cog"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>