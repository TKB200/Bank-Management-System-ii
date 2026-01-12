<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once 'db_config.php';

$account_id = isset($_GET['id']) ? $_GET['id'] : 0;

if (!$account_id) {
    die("Invalid Account ID");
}

// Fetch account details
$stmt = $pdo->prepare("
    SELECT a.*, u.full_name, u.username 
    FROM accounts a 
    JOIN users u ON a.user_id = u.id 
    WHERE a.id = ?
");
$stmt->execute([$account_id]);
$account = $stmt->fetch();

if (!$account) {
    die("Account not found");
}

// Fetch transactions for this account
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE account_id = ? ORDER BY transaction_date DESC");
$stmt->execute([$account_id]);
$transactions = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bank Statement - <?php echo $account['account_number']; ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background: white; padding: 40px; }
        .statement-header { text-align: center; margin-bottom: 40px; border-bottom: 2px solid var(--primary-blue); padding-bottom: 20px; }
        .bank-logo { width: 80px; margin-bottom: 10px; }
        .info-grid { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .info-box h4 { margin-top: 0; color: #555; text-transform: uppercase; font-size: 0.8rem; }
        .info-box p { margin: 5px 0; font-weight: bold; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #f0f0f0; padding: 12px; border: 1px solid #ccc; text-align: left; }
        td { padding: 12px; border: 1px solid #ccc; }
        
        .footer { margin-top: 50px; text-align: center; font-size: 0.8rem; color: #777; border-top: 1px solid #eee; padding-top: 20px; }
        
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px; text-align: right;">
        <button class="action-btn" onclick="window.print()" style="background: #008a45; padding: 10px 20px; color: white; border: none; cursor: pointer;">
            <i class="fas fa-print"></i> CONFIRM PRINT
        </button>
        <a href="accounts.php" style="margin-left: 10px; text-decoration: none; color: #666;">Back to Accounts</a>
    </div>

    <div class="statement-header">
        <img src="https://cdn-icons-png.flaticon.com/512/2830/2830284.png" class="bank-logo" alt="Logo">
        <h1>SKY BANK LIMITED</h1>
        <p>Official Transaction Statement</p>
    </div>

    <div class="info-grid">
        <div class="info-box">
            <h4>ACCOUNT HOLDER</h4>
            <p><?php echo htmlspecialchars($account['full_name']); ?></p>
            <p>User ID: @<?php echo $account['username']; ?></p>
        </div>
        <div class="info-box" style="text-align: center;">
            <h4>ACCOUNT NUMBER</h4>
            <p style="font-size: 1.2rem;"><?php echo $account['account_number']; ?></p>
            <p>Type: <?php echo $account['account_type']; ?></p>
        </div>
        <div class="info-box" style="text-align: right;">
            <h4>STATEMENT PERIOD</h4>
            <p>Generated: <?php echo date('Y-m-d'); ?></p>
            <p>Current Balance: <span style="color: var(--primary-blue);">$<?php echo number_format($account['balance'], 2); ?></span></p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Date & Time</th>
                <th>Description</th>
                <th>Type</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($transactions as $t): ?>
                <tr>
                    <td><?php echo $t['transaction_date']; ?></td>
                    <td><?php echo htmlspecialchars($t['description']); ?></td>
                    <td style="text-transform: capitalize;"><?php echo $t['type']; ?></td>
                    <td><strong style="color: <?php echo $t['type'] == 'deposit' ? 'green' : 'red'; ?>;">
                        <?php echo $t['type'] == 'deposit' ? '+' : '-'; ?>$<?php echo number_format($t['amount'], 2); ?>
                    </strong></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        <p>This is a computer-generated document and does not require a physical signature.</p>
        <p>© 2026 Sky Bank Limited. Confidential Document.</p>
    </div>

    <script>
        // Auto trigger print dialog if requested
        if (window.location.search.includes('autoprint=true')) {
            window.print();
        }
    </script>
</body>
</html>
