<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$search = $_GET['search'] ?? '';
$filter = $_GET['filter'] ?? 'All Savings';

$query = "SELECT s.*, c.first_name, c.last_name, c.phone_number, c.account_number as acc_num 
          FROM savings s 
          JOIN customers c ON s.customer_id = c.id";
$params = [];

$where_clauses = [];

if ($search) {
    $where_clauses[] = "(c.first_name LIKE ? OR c.last_name LIKE ? OR c.account_number LIKE ? OR c.customer_id LIKE ?)";
    $params = array_merge($params, ["%$search%", "%$search%", "%$search%", "%$search%"]);
}

if ($filter == 'High Balance') {
    $where_clauses[] = "s.balance >= 1000000";
} elseif ($filter == 'Low Balance') {
    $where_clauses[] = "s.balance < 100000";
}

if (!empty($where_clauses)) {
    $query .= " WHERE " . implode(" AND ", $where_clauses);
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$savings = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Savings Accounts - Vantage</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .page-header { margin-bottom: 2.5rem; }
        .page-title { font-weight: 700; font-size: 1.75rem; margin-bottom: 0.5rem; }
        .page-subtitle { color: var(--text-grey); font-size: 0.9rem; }
        .btn-update-small { background: var(--primary-gradient); color: white; padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; font-size: 0.75rem; font-weight: 700; transition: 0.3s; display: inline-flex; align-items: center; justify-content: center; white-space: nowrap; }
        .btn-update-small:hover { transform: translateY(-1px); background: var(--primary-gradient-hover); box-shadow: 0 4px 10px rgba(29, 78, 216, 0.22); }
    </style>
</head>
<body class="app-container">
    <?php include 'includes/sidebar.php'; ?>
    <main class="main-content">
        <?php include 'includes/header.php'; ?>
        
        <div class="content-wrapper animate__animated animate__fadeIn">
            <div class="page-header-card">
                <h1>All Savings Accounts</h1>
                <p>View and manage all customer savings accounts</p>
                <form action="" method="GET" class="search-controls">
                    <div class="search-box">
                        <div class="search-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="11" cy="11" r="7" stroke="var(--primary-blue)" stroke-width="2"/>
                                <path d="M20 20L16 16" stroke="var(--primary-blue)" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <input type="text" name="search" placeholder="Search by customer name, account number, or ID..." value="<?php echo htmlspecialchars($search); ?>" autocomplete="off" class="search-input" data-type="savings">
                        <div class="search-suggestions"></div>
                    </div>
                    <div class="filter-box">
                        <div class="filter-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--primary-blue)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon></svg>
                        </div>
                        <select name="filter" class="filter-select" onchange="this.form.submit()">
                            <option value="All Savings" <?php echo $filter == 'All Savings' ? 'selected' : ''; ?>>All Savings</option>
                            <option value="High Balance" <?php echo $filter == 'High Balance' ? 'selected' : ''; ?>>High Balance (> 1M)</option>
                            <option value="Low Balance" <?php echo $filter == 'Low Balance' ? 'selected' : ''; ?>>Low Balance (< 100k)</option>
                        </select>
                    </div>
                </form>
                <a href="savings_update.php" class="btn-create-header">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    Create New
                </a>
            </div>

            <div class="table-card">
                <div style="padding: 1.5rem 2rem; border-bottom: 1px solid #f0f0f0; background: #fff;">
                    <span style="font-size: 0.85rem; font-weight: 600; color: var(--text-grey);">Showing <?php echo count($savings); ?> of <?php echo count($savings); ?> accounts</span>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Account ID</th>
                            <th>Customer Name</th>
                            <th>Account Number</th>
                            <th>Phone Number</th>
                            <th>Current Balance</th>
                            <th>Last Transaction</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($savings as $s): ?>
                            <tr>
                                <td style="font-weight: 700;">S<?php echo str_pad($s['id'], 3, '0', STR_PAD_LEFT); ?></td>
                                <td style="font-weight: 600;"><?php echo $s['first_name'] . ' ' . $s['last_name']; ?></td>
                                <td style="color: var(--text-grey);"><?php echo $s['acc_num']; ?></td>
                                <td style="color: var(--text-grey);"><?php echo $s['phone_number']; ?></td>
                                <td style="font-weight: 700; color: var(--primary-orange);">₦<?php echo number_format($s['balance']); ?></td>
                                <td style="color: var(--text-grey);"><?php echo date('n/j/Y', strtotime($s['last_transaction_date'])); ?></td>
                                <td>
                                    <a href="savings_update.php?id=<?php echo $s['id']; ?>" class="btn-update-small">Update Savings</a>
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
