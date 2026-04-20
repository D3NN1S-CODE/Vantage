<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$search = $_GET['search'] ?? '';
$filter = $_GET['filter'] ?? 'All Loans';

$query = "SELECT l.*, c.first_name, c.last_name FROM loans l JOIN customers c ON l.customer_id = c.id";
$params = [];

if ($search) {
    $query .= " WHERE (c.first_name LIKE ? OR c.last_name LIKE ? OR l.loan_id LIKE ?)";
    $params = ["%$search%", "%$search%", "%$search%"];
}

if ($filter != 'All Loans') {
    $query .= ($search ? " AND" : " WHERE") . " l.status = ?";
    $params[] = ($filter == 'Open' ? 'OPEN' : 'CLOSED');
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$loans = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Loans - Zircon Ledger</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        .table-card { background: white; padding: 2.5rem; border-radius: 20px; box-shadow: var(--card-shadow); margin-top: 2rem; overflow-x: auto; }
        .data-table { width: 100%; border-collapse: collapse; min-width: 1000px; }
        .data-table th { text-align: left; padding: 1.25rem 1rem; color: var(--text-grey); font-weight: 600; font-size: 0.85rem; border-bottom: 1px solid #eee; text-transform: uppercase; }
        .data-table td { padding: 1.25rem 1rem; border-bottom: 1px solid #f9f9f9; font-size: 0.9rem; vertical-align: middle; }
        .status-badge { padding: 0.4rem 0.8rem; border-radius: 5px; font-size: 0.75rem; font-weight: 700; display: inline-block; }
        .status-open { background: #E8F5E9; color: #2E7D32; }
        .status-closed { background: #ECEFF1; color: #455A64; }
        .search-container { display: flex; gap: 1rem; margin-bottom: 2rem; }
        .search-box { flex: 1; position: relative; }
        .search-box input { width: 100%; padding: 0.8rem 3rem; border: 1.5px solid var(--primary-orange); border-radius: 25px; outline: none; }
        .search-icon { position: absolute; left: 1.25rem; top: 50%; transform: translateY(-50%); color: var(--text-grey); }
        .filter-select { padding: 0.8rem 1.5rem; border: 1.5px solid var(--primary-orange); border-radius: 25px; outline: none; background: white; cursor: pointer; min-width: 180px; }
    </style>
</head>
<body class="app-container">
    <?php include 'includes/sidebar.php'; ?>
    <main class="main-content">
        <?php include 'includes/header.php'; ?>
        
        <div class="content-wrapper animate__animated animate__fadeIn">
            <div class="page-header-card">
                <h1>All Loans</h1>
                <p>View and manage all customer loans</p>
                <form action="" method="GET" class="search-controls">
                    <div class="search-box">
                        <div class="search-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="11" cy="11" r="7" stroke="#FF6600" stroke-width="2"/>
                                <path d="M20 20L16 16" stroke="#FF6600" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <input type="text" name="search" placeholder="Search by customer name or loan ID..." value="<?php echo htmlspecialchars($search); ?>" autocomplete="off" class="search-input" data-type="loans">
                        <div class="search-suggestions"></div>
                    </div>
                    <div class="filter-box">
                        <div class="filter-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#FF6600" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon></svg>
                        </div>
                        <select name="filter" class="filter-select" onchange="this.form.submit()">
                            <option value="All Loans" <?php echo $filter == 'All Loans' ? 'selected' : ''; ?>>All Loans</option>
                            <option value="Open" <?php echo $filter == 'Open' ? 'selected' : ''; ?>>Open</option>
                            <option value="Closed" <?php echo $filter == 'Closed' ? 'selected' : ''; ?>>Closed</option>
                        </select>
                    </div>
                </form>
                <a href="loan_create.php" class="btn-create-header">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    Create New
                </a>
            </div>

            <div class="table-card">
                <p style="font-size: 0.85rem; color: var(--text-grey); margin-bottom: 1.5rem;">Showing <?php echo count($loans); ?> of <?php echo count($loans); ?> loans</p>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Loan ID</th>
                            <th>Customer Name</th>
                            <th>Loan Amount</th>
                            <th>Tenure</th>
                            <th>Monthly Payment</th>
                            <th>Remaining Balance</th>
                            <th>Disbursed Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($loans as $l): ?>
                            <tr>
                                <td style="font-weight: 600;"><?php echo $l['loan_id']; ?></td>
                                <td style="font-weight: 500;"><?php echo $l['first_name'] . ' ' . $l['last_name']; ?></td>
                                <td>₦<?php echo number_format($l['amount']); ?></td>
                                <td><?php echo $l['tenure']; ?> months</td>
                                <td>₦<?php echo number_format($l['monthly_payment']); ?>/mo</td>
                                <td style="color: <?php echo $l['remaining_balance'] > 0 ? 'var(--primary-orange)' : 'var(--success-green)'; ?>; font-weight: 600;">
                                    <?php echo $l['remaining_balance'] > 0 ? '₦' . number_format($l['remaining_balance']) : 'NO'; ?>
                                </td>
                                <td><?php echo date('n/j/Y', strtotime($l['disbursed_date'])); ?></td>
                                <td>
                                    <span class="status-badge <?php echo $l['status'] == 'OPEN' ? 'status-open' : 'status-closed'; ?>">
                                        <?php echo $l['status']; ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
