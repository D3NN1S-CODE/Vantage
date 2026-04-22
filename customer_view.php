<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$search = $_GET['search'] ?? '';
$filter = $_GET['filter'] ?? 'All Customers';

$query = "SELECT * FROM customers";
$params = [];

if ($search) {
    $query .= " WHERE first_name LIKE ? OR last_name LIKE ? OR customer_id LIKE ? OR email LIKE ?";
    $params = ["%$search%", "%$search%", "%$search%", "%$search%"];
}

if ($filter != 'All Customers') {
    $query .= ($search ? " AND" : " WHERE") . " address_status = ?";
    $params[] = ($filter == 'Verified' ? 'VERIFIED' : 'NOT VERIFIED');
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$customers = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Customers - Vantage</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .page-header { margin-bottom: 2.5rem; }
        .page-title { font-weight: 700; font-size: 1.75rem; margin-bottom: 0.5rem; }
        .page-subtitle { color: var(--text-grey); font-size: 0.9rem; }
        .customer-avatar { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; }
        .status-badge { padding: 0.4rem 0.75rem; border-radius: 8px; font-size: 0.7rem; font-weight: 700; display: inline-block; letter-spacing: 0.5px; }
        .status-verified { background: #E8F5E9; color: #2E7D32; }
        .status-not-verified { background: #FFEBEE; color: #D32F2F; }
        .customer-name-cell { display: flex; align-items: center; gap: 1rem; }
        .location-cell { display: flex; flex-direction: column; }
        .location-state { font-weight: 600; font-size: 0.85rem; }
        .location-lga { font-size: 0.75rem; color: var(--text-grey); }
    </style>
</head>
<body class="app-container">
    <?php include 'includes/sidebar.php'; ?>
    <main class="main-content">
        <?php include 'includes/header.php'; ?>
        
        <div class="content-wrapper animate__animated animate__fadeIn">
            <div class="page-header-card">
                <h1>All Customers</h1>
                <p>View and manage all registered customers</p>
                <form action="" method="GET" class="search-controls">
                    <div class="search-box">
                        <div class="search-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="11" cy="11" r="7" stroke="var(--primary-blue)" stroke-width="2"/>
                                <path d="M20 20L16 16" stroke="var(--primary-blue)" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <input type="text" name="search" placeholder="Who are you looking for?" value="<?php echo htmlspecialchars($search); ?>" autocomplete="off" class="search-input" data-type="customers">
                        <div class="search-suggestions"></div>
                    </div>
                    <div class="filter-box">
                        <div class="filter-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--primary-blue)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon></svg>
                        </div>
                        <select name="filter" class="filter-select" onchange="this.form.submit()">
                            <option value="All Customers" <?php echo $filter == 'All Customers' ? 'selected' : ''; ?>>All Customers</option>
                            <option value="Verified" <?php echo $filter == 'Verified' ? 'selected' : ''; ?>>Verified</option>
                            <option value="Not Verified" <?php echo $filter == 'Not Verified' ? 'selected' : ''; ?>>Not Verified</option>
                        </select>
                    </div>
                </form>
                <a href="customer_create.php" class="btn-create-header">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    Create New
                </a>
            </div>

            <div class="table-card">
                <div style="padding: 1.5rem 2rem; border-bottom: 1px solid #f0f0f0; background: #fff;">
                    <span style="font-size: 0.85rem; font-weight: 600; color: var(--text-grey);">Showing <?php echo count($customers); ?> of <?php echo count($customers); ?> customers</span>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Customer ID</th>
                            <th>Email</th>
                            <th>Phone Number</th>
                            <th>Location</th>
                            <th>Registration Date</th>
                            <th>Address Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($customers as $c): ?>
                            <tr class="customer-row" onclick="window.location='customer_profile.php?id=<?php echo $c['id']; ?>'" style="cursor: pointer;">
                                <td>
                                    <div class="customer-name-cell">
                                        <div class="view-profile-card">View Profile</div>
                                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($c['first_name'].' '.$c['last_name']); ?>&background=random" class="customer-avatar" alt="">
                                        <span style="font-weight: 600; font-size: 0.9rem;"><?php echo $c['first_name'] . ' ' . $c['last_name']; ?></span>
                                    </div>
                                </td>
                                <td style="font-weight: 700; color: var(--primary-black);"><?php echo $c['customer_id']; ?></td>
                                <td style="color: var(--text-grey);"><?php echo $c['email']; ?></td>
                                <td style="color: var(--text-grey);"><?php echo $c['phone_number']; ?></td>
                                <td>
                                    <div class="location-cell">
                                        <span class="location-state"><?php echo $c['state_of_origin']; ?></span>
                                        <span class="location-lga"><?php echo $c['lga']; ?></span>
                                    </div>
                                </td>
                                <td style="color: var(--text-grey);"><?php echo date('n/j/Y', strtotime($c['created_at'])); ?></td>
                                <td>
                                    <span class="status-badge <?php echo $c['address_status'] == 'VERIFIED' ? 'status-verified' : 'status-not-verified'; ?>">
                                        <?php echo $c['address_status'] == 'VERIFIED' ? 'VERIFIED' : 'NOT VERIFIED'; ?>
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
