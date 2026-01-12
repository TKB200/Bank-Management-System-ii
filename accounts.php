<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once 'db_config.php';

$stmt = $pdo->prepare("SELECT a.*, u.full_name FROM accounts a JOIN users u ON a.user_id = u.id");
$stmt->execute();
$accounts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accounts Queries - Sky Bank Limited</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .table-container {
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid var(--border-color);
        }

        th {
            background: var(--primary-blue);
            color: white;
            text-align: left;
            padding: 10px;
            font-size: 0.9rem;
        }

        td {
            padding: 10px;
            border: 1px solid #ddd;
            font-size: 0.9rem;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        .action-btn {
            padding: 5px 10px;
            background: var(--primary-blue);
            color: white;
            text-decoration: none;
            border-radius: 3px;
            font-size: 0.8rem;
        }

        .page-header {
            padding: 10px 20px;
            background: #f0f0f0;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <img src="https://cdn-icons-png.flaticon.com/512/2830/2830284.png" alt="Bank Logo">
            <h2>Sky Bank Limited</h2>
        </div>
        <div class="menu-list-title"><i class="fas fa-list"></i> Menu List</div>
        <ul class="nav-links">
            <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="employees.php"><i class="fas fa-users"></i> Employee Queries</a></li>
            <li class="active"><a href="accounts.php"><i class="fas fa-file-invoice-dollar"></i> Accounts Queries</a>
            </li>
            <li><a href="balance.php"><i class="fas fa-wallet"></i> Balance Record</a></li>
            <li><a href="profile.php"><i class="fas fa-user-circle"></i> Account Profile</a></li>
            <li><a href="change_password.php"><i class="fas fa-key"></i> Change Password</a></li>
            <li style="margin-top: 20px;"><a href="logout.php"><i class="fas fa-power-off"></i> Log Out</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <span><i class="fas fa-file-invoice-dollar"></i> Accounts Queries</span>
            <div class="window-controls">
                <span><i class="fas fa-minus"></i></span>
                <span><i class="fas fa-square"></i></span>
                <span><a href="index.php" style="color: inherit;"><i class="fas fa-times"></i></a></span>
            </div>
        </div>

        <div class="page-header">
            <h3>Bank Account Records</h3>
            <a href="open_account.php" class="action-btn" style="text-decoration: none;"><i class="fas fa-plus"></i>
                Open New Account</a>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Account No</th>
                        <th>Account Holder</th>
                        <th>Type</th>
                        <th>Balance</th>
                        <th>Status</th>
                        <th>Opened On</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($accounts)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">No account records found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($accounts as $acc): ?>
                            <tr>
                                <td>
                                    <?php echo htmlspecialchars($acc['account_number']); ?>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($acc['full_name']); ?>
                                </td>
                                <td>
                                    <?php echo $acc['account_type']; ?>
                                </td>
                                <td><strong>$
                                        <?php echo number_format($acc['balance'], 2); ?>
                                    </strong></td>
                                <td>
                                    <span
                                        style="color: <?php echo $acc['status'] == 'active' ? 'green' : 'red'; ?>; font-weight: bold;">
                                        <?php echo strtoupper($acc['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php echo date('Y-m-d', strtotime($acc['created_at'])); ?>
                                </td>
                                <td>
                                    <a href="print_statement.php?id=<?php echo $acc['id']; ?>" class="action-btn">Statement</a>
                                    <a href="#" class="action-btn" style="background: #008a45;">Manage</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>