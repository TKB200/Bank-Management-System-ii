<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once 'db_config.php';

$stmt = $pdo->prepare("
    SELECT t.*, a.account_number, u.full_name 
    FROM transactions t 
    JOIN accounts a ON t.account_id = a.id 
    JOIN users u ON a.user_id = u.id 
    ORDER BY t.transaction_date DESC
");
$stmt->execute();
$transactions = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Balance Record - Sky Bank Limited</title>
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

        .type-pill {
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        .type-deposit {
            background: #dff0d8;
            color: #3c763d;
        }

        .type-withdraw {
            background: #f2dede;
            color: #a94442;
        }

        /* Print Specific Styles */
        @media print {

            .sidebar,
            .top-bar,
            .action-btn,
            .window-controls {
                display: none !important;
            }

            .main-content {
                margin: 0 !important;
                border: none !important;
                box-shadow: none !important;
            }

            body {
                background: white !important;
            }

            table {
                width: 100% !important;
                border: 1px solid #000 !important;
            }

            th,
            td {
                border: 1px solid #ccc !important;
            }

            .print-header {
                display: block !important;
                text-align: center;
                margin-bottom: 30px;
            }

            .print-header h1 {
                color: #4a76d8;
            }
        }

        .print-header {
            display: none;
        }
    </style>
</head>

<body>
    <div class="print-header">
        <h1>SKY BANK LIMITED</h1>
        <p>OFFICIAL ACCOUNT STATEMENT</p>
        <hr>
        <p style="text-align: right;">Generated on: <?php echo date('Y-m-d H:i:s'); ?></p>
    </div>
    <div class="sidebar">
        <div class="sidebar-header">
            <img src="https://cdn-icons-png.flaticon.com/512/2830/2830284.png" alt="Bank Logo">
            <h2>Sky Bank Limited</h2>
        </div>
        <div class="nav-links">
            <li style="list-style: none;"><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
            <li style="list-style: none;"><a href="employees.php"><i class="fas fa-users"></i> Employee Queries</a></li>
            <li style="list-style: none;"><a href="accounts.php"><i class="fas fa-file-invoice-dollar"></i> Accounts
                    Queries</a></li>
            <li class="active" style="list-style: none;"><a href="balance.php"><i class="fas fa-wallet"></i> Balance
                    Record</a></li>
            <li style="list-style: none;"><a href="profile.php"><i class="fas fa-user-circle"></i> Account Profile</a>
            </li>
            <li style="list-style: none;"><a href="change_password.php"><i class="fas fa-key"></i> Change Password</a>
            </li>
            <li style="list-style: none; margin-top: 20px;"><a href="logout.php"><i class="fas fa-power-off"></i> Log
                    Out</a></li>
        </div>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <span><i class="fas fa-wallet"></i> Balance Record</span>
        </div>

        <div
            style="padding: 10px 20px; background: #f0f0f0; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between;">
            <h3>Transaction History</h3>
            <button class="action-btn" style="background: #008a45;" onclick="window.print()"><i
                    class="fas fa-print"></i> Print Statement</button>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Account</th>
                        <th>Holder</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($transactions)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">No transactions found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($transactions as $t): ?>
                            <tr>
                                <td><?php echo $t['transaction_date']; ?></td>
                                <td><?php echo htmlspecialchars($t['account_number']); ?></td>
                                <td><?php echo htmlspecialchars($t['full_name']); ?></td>
                                <td>
                                    <span class="type-pill type-<?php echo $t['type']; ?>">
                                        <?php echo $t['type']; ?>
                                    </span>
                                </td>
                                <td><strong style="color: <?php echo $t['type'] == 'deposit' ? 'green' : 'red'; ?>;">
                                        <?php echo $t['type'] == 'deposit' ? '+' : '-'; ?>$<?php echo number_format($t['amount'], 2); ?>
                                    </strong></td>
                                <td><?php echo htmlspecialchars($t['description']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>