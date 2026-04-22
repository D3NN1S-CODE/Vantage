<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'] ?? null;
$customer = null;
if ($id) {
    $stmt = $pdo->prepare("SELECT s.*, c.first_name, c.last_name FROM savings s JOIN customers c ON s.customer_id = c.id WHERE s.id = ?");
    $stmt->execute([$id]);
    $customer = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $savings_id = $_POST['savings_id'];
    $amount = $_POST['amount'];
    $type = $_POST['type']; // 'SAVINGS_DEPOSIT' or 'SAVINGS_WITHDRAWAL'
    
    $pdo->beginTransaction();
    try {
        if ($type == 'SAVINGS_DEPOSIT') {
            $pdo->prepare("UPDATE savings SET balance = balance + ? WHERE id = ?")->execute([$amount, $savings_id]);
        } else {
            $pdo->prepare("UPDATE savings SET balance = balance - ? WHERE id = ?")->execute([$amount, $savings_id]);
        }
        
        $stmt = $pdo->prepare("SELECT customer_id FROM savings WHERE id = ?");
        $stmt->execute([$savings_id]);
        $cust_id = $stmt->fetchColumn();
        
        $pdo->prepare("INSERT INTO transactions (type, customer_id, amount, description) VALUES (?, ?, ?, ?)")
            ->execute([$type, $cust_id, $amount, ($type == 'SAVINGS_DEPOSIT' ? 'Deposit' : 'Withdrawal')]);
            
        $pdo->commit();
        header("Location: savings_view.php?success=1");
        exit();
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Transaction failed.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Savings - Vantage</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .update-card { background: white; padding: 3rem; border-radius: 20px; box-shadow: var(--card-shadow); max-width: 600px; margin: 0 auto; text-align: center; }
        .btn-group { display: flex; gap: 1.5rem; margin-top: 2.5rem; }
        .btn-modal { flex: 1; padding: 1rem; border-radius: 12px; font-weight: 700; cursor: pointer; transition: 0.3s; border: none; }
        .btn-deposit { background: #4CAF50; color: white; }
        .btn-withdraw { background: #F44336; color: white; }
        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: none; justify-content: center; align-items: center; z-index: 2000; }
        .modal-content { background: white; padding: 2.5rem; border-radius: 20px; width: 450px; position: relative; animation: zoomIn 0.3s ease; }
        @keyframes zoomIn { from { transform: scale(0.9); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    </style>
</head>
<body class="app-container">
    <?php include 'includes/sidebar.php'; ?>
    <main class="main-content">
        <?php include 'includes/header.php'; ?>
        
        <div class="content-wrapper animate__animated animate__fadeIn">
            <h1 style="font-weight: 700; font-size: 1.75rem; margin-bottom: 2.5rem; text-align: center;">Update Savings</h1>
            
            <div class="update-card">
                <?php if ($customer): ?>
                    <div style="width: 80px; height: 80px; border-radius: 50%; background: var(--primary-grey); margin: 0 auto 1.5rem; display: flex; align-items: center; justify-content: center; font-size: 2rem;">👤</div>
                    <h2 style="font-weight: 700; margin-bottom: 0.5rem;"><?php echo $customer['first_name'].' '.$customer['last_name']; ?></h2>
                    <p style="color: var(--text-grey); font-size: 0.9rem; margin-bottom: 2rem;">Current Balance: <span style="color: var(--primary-orange); font-weight: 700;">₦<?php echo number_format($customer['balance']); ?></span></p>
                    
                    <div class="btn-group">
                        <button class="btn-modal btn-deposit" onclick="openModal('SAVINGS_DEPOSIT')">+ Add Funds</button>
                        <button class="btn-modal btn-withdraw" onclick="openModal('SAVINGS_WITHDRAWAL')">- Withdraw</button>
                    </div>
                <?php else: ?>
                    <div class="page-header-card" style="margin-bottom: 0;">
                        <h1 style="margin-top: 0;">Select a Savings Account</h1>
                        <p>Search for a customer to update their savings</p>
                        <form action="" method="GET" class="search-controls">
                            <div class="search-box">
                                <div class="search-icon">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="11" cy="11" r="7" stroke="var(--primary-blue)" stroke-width="2"/>
                                        <path d="M20 20L16 16" stroke="var(--primary-blue)" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                </div>
                                <input type="text" name="search" placeholder="Search by customer name or account number..." autocomplete="off" class="search-input" data-type="savings">
                                <div class="search-suggestions"></div>
                            </div>
                            <a href="savings_view.php" class="btn-create-header" style="position: static; margin-left: auto;">
                                View All
                            </a>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <div id="txnModal" class="modal-overlay">
        <div class="modal-content">
            <h3 id="modalTitle" style="font-weight: 700; font-size: 1.25rem; margin-bottom: 1.5rem;">Add Funds</h3>
            <form action="" method="POST">
                <input type="hidden" name="savings_id" value="<?php echo $id; ?>">
                <input type="hidden" id="txnType" name="type" value="">
                <div class="form-group">
                    <label class="form-label">Amount (In Naira)</label>
                    <input type="number" name="amount" class="form-control" placeholder="Enter amount" required>
                </div>
                <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                    <button type="button" class="btn-modal" style="background: #eee; color: #333;" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn-modal" style="background: var(--primary-gradient); color: white;">Update</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(type) {
            document.getElementById('txnType').value = type;
            document.getElementById('modalTitle').innerText = type === 'SAVINGS_DEPOSIT' ? 'Add Funds' : 'Withdraw Funds';
            document.getElementById('txnModal').style.display = 'flex';
        }
        function closeModal() {
            document.getElementById('txnModal').style.display = 'none';
        }
    </script>
</body>
</html>
