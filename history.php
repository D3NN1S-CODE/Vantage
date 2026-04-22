<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$search = $_GET['search'] ?? '';
$type = $_GET['type'] ?? '';

$query = "SELECT t.*, c.first_name, c.last_name FROM transactions t JOIN customers c ON t.customer_id = c.id";
$params = [];

if ($search || $type) {
    $query .= " WHERE";
    $clauses = [];
    if ($search) {
        $clauses[] = " (c.first_name LIKE ? OR c.last_name LIKE ? OR t.reference_id LIKE ?)";
        $params[] = "%$search%"; $params[] = "%$search%"; $params[] = "%$search%";
    }
    if ($type) {
        $clauses[] = " t.type = ?";
        $params[] = $type;
    }
    $query .= implode(" AND", $clauses);
}
$query .= " ORDER BY t.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$transactions = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History - Vantage</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .type-badge { padding: 0.4rem 0.8rem; border-radius: 20px; font-size: 0.7rem; font-weight: 700; text-transform: none; white-space: nowrap; }
        .type-loan { background: #E3F2FD; color: #1976D2; }
        .type-savings { background: #E8F5E9; color: #2E7D32; }
        .type-withdraw { background: #FFEBEE; color: #D32F2F; }
    </style>
</head>
<body class="app-container">
    <?php include 'includes/sidebar.php'; ?>
    <main class="main-content">
        <?php include 'includes/header.php'; ?>
        
        <div class="content-wrapper animate__animated animate__fadeIn">
            <div class="page-header-card">
                <h1>Transaction History</h1>
                <p>View and manage all financial logs</p>
                <form action="" method="GET" class="search-controls">
                    <div class="search-box">
                        <div class="search-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="11" cy="11" r="7" stroke="var(--primary-blue)" stroke-width="2"/>
                                <path d="M20 20L16 16" stroke="var(--primary-blue)" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <input type="text" name="search" placeholder="Search by customer name or transaction ID..." value="<?php echo htmlspecialchars($search); ?>" autocomplete="off" class="search-input" data-type="customers">
                        <div class="search-suggestions"></div>
                    </div>
                    <div class="filter-box">
                        <div class="filter-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--primary-blue)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon></svg>
                        </div>
                        <select name="type" class="filter-select" onchange="this.form.submit()">
                            <option value="">All Transactions</option>
                            <option value="LOAN_DISBURSEMENT" <?php echo $type == 'LOAN_DISBURSEMENT' ? 'selected' : ''; ?>>Loan Disbursement</option>
                            <option value="SAVINGS_DEPOSIT" <?php echo $type == 'SAVINGS_DEPOSIT' ? 'selected' : ''; ?>>Savings Deposit</option>
                            <option value="SAVINGS_WITHDRAWAL" <?php echo $type == 'SAVINGS_WITHDRAWAL' ? 'selected' : ''; ?>>Savings Withdrawal</option>
                        </select>
                    </div>
                </form>
            </div>

            <div class="table-card">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Transaction ID</th>
                            <th>Customer</th>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $t): ?>
                            <tr>
                                <td style="color: var(--text-grey);"><?php echo date('m/d/Y', strtotime($t['created_at'])); ?></td>
                                <td style="font-weight: 700;">#TXN-<?php echo str_pad($t['id'], 4, '0', STR_PAD_LEFT); ?></td>
                                <td style="font-weight: 600;"><?php echo $t['first_name'].' '.$t['last_name']; ?></td>
                                <td>
                                    <span class="type-badge <?php echo strpos($t['type'], 'LOAN')!==false?'type-loan':(strpos($t['type'], 'WITHDRAWAL')!==false?'type-withdraw':'type-savings'); ?>">
                                        <?php echo ucwords(strtolower(str_replace('_', ' ', $t['type']))); ?>
                                    </span>
                                </td>
                                <td style="font-weight: 700; color: <?php echo (strpos($t['type'], 'WITHDRAWAL')!==false || strpos($t['type'], 'DISBURSEMENT')!==false)?'var(--danger-red)':'var(--success-green)'; ?>">
                                    <?php echo (strpos($t['type'], 'WITHDRAWAL')!==false || strpos($t['type'], 'DISBURSEMENT')!==false)?'-':'+'; ?>
                                    ₦<?php echo number_format($t['amount']); ?>
                                </td>
                                <td><span style="display:inline-block; width:8px; height:8px; background:#4CAF50; border-radius:50%; margin-right:5px;"></span> <span style="font-size:0.75rem; font-weight:700; color:#4CAF50;">SUCCESS</span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
