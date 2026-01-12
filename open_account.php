<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once 'db_config.php';

$message = '';
$error = '';

// Fetch all clients to link accounts to
$stmt = $pdo->prepare("SELECT id, full_name FROM users WHERE role = 'client' OR role = 'employee'");
$stmt->execute();
$users = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'];
    $account_type = $_POST['account_type'];
    $initial_balance = $_POST['balance'];
    $account_number = $_POST['account_number'];

    // Check if account number already exists
    $check = $pdo->prepare("SELECT id FROM accounts WHERE account_number = ?");
    $check->execute([$account_number]);

    if ($check->fetch()) {
        $error = "Account number already exists!";
    } else {
        $pdo->beginTransaction();
        try {
            // Create account
            $stmt = $pdo->prepare("INSERT INTO accounts (user_id, account_number, account_type, balance, status) VALUES (?, ?, ?, ?, 'active')");
            $stmt->execute([$user_id, $account_number, $account_type, $initial_balance]);
            $account_id = $pdo->lastInsertId();

            // Record initial deposit transaction if balance > 0
            if ($initial_balance > 0) {
                $t_stmt = $pdo->prepare("INSERT INTO transactions (account_id, type, amount, description) VALUES (?, 'deposit', ?, 'Initial account opening deposit')");
                $t_stmt->execute([$account_id, $initial_balance]);
            }

            $pdo->commit();
            $message = "Bank account opened successfully!";
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Database error: " . $e->getMessage();
        }
    }
}

// Generate a random account number for convenience
$generated_acc_no = "SB" . rand(100000, 999999) . rand(10, 99);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Open New Account - Sky Bank Limited</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .form-card {
            max-width: 650px;
            margin: 30px auto;
            border: 1px solid var(--border-color);
            background: #fff;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .form-header {
            background: var(--primary-blue);
            color: white;
            padding: 12px 20px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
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
            color: #444;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            outline: none;
            background: #fdfdfd;
        }

        .form-group input:focus {
            border-color: var(--primary-blue);
        }

        .btn-group {
            margin-top: 20px;
            display: flex;
            gap: 10px;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }

        .save-btn {
            background: #008a45;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }

        .back-btn {
            background: #666;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
        }

        .alert {
            padding: 12px;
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
            <li><a href="employees.php"><i class="fas fa-users"></i> Employee Queries</a></li>
            <li class="active"><a href="accounts.php"><i class="fas fa-file-invoice-dollar"></i> Accounts Queries</a>
            </li>
            <li><a href="balance.php"><i class="fas fa-wallet"></i> Balance Record</a></li>
            <li><a href="logout.php"><i class="fas fa-power-off"></i> Log Out</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <span><i class="fas fa-plus-circle"></i> Create Customer Account</span>
        </div>

        <div class="form-card">
            <div class="form-header">
                <i class="fas fa-university"></i>
                <span>Open New Bank Account</span>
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
                        <label>Select Account Holder</label>
                        <select name="user_id" required>
                            <option value="">-- Select Customer --</option>
                            <?php foreach ($users as $user): ?>
                                <option value="<?php echo $user['id']; ?>">
                                    <?php echo htmlspecialchars($user['full_name']); ?> (ID:
                                    <?php echo $user['id']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Account Number</label>
                            <input type="text" name="account_number" value="<?php echo $generated_acc_no; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Account Type</label>
                            <select name="account_type" required>
                                <option value="Saving">Saving Account</option>
                                <option value="Current">Current Account</option>
                                <option value="ATM">ATM Account</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Initial Opening Balance ($)</label>
                        <input type="number" step="0.01" name="balance" value="0.00" min="0" required>
                        <small style="color: #666;">Minimum suggested deposit: $100.00</small>
                    </div>

                    <div class="btn-group">
                        <button type="submit" class="save-btn">OPEN ACCOUNT</button>
                        <a href="accounts.php" class="back-btn">CANCEL</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>