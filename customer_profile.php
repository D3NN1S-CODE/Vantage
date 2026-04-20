<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: customer_view.php");
    exit();
}

// Fetch customer data
$stmt = $pdo->prepare("SELECT * FROM customers WHERE id = ?");
$stmt->execute([$id]);
$c = $stmt->fetch();

if (!$c) {
    die("Customer not found.");
}

// Fetch financial summaries
$stmt = $pdo->prepare("SELECT SUM(amount) FROM loans WHERE customer_id = ? AND status = 'OPEN'");
$stmt->execute([$id]);
$loans_given = $stmt->fetchColumn() ?: 0;

$stmt = $pdo->prepare("SELECT balance FROM savings WHERE customer_id = ?");
$stmt->execute([$id]);
$total_savings = $stmt->fetchColumn() ?: 0;

$has_active_loans = ($loans_given > 0) ? 'Yes' : 'No';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Profile - <?php echo $c['first_name']; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
</head>
<body class="app-container">
    <?php include 'includes/sidebar.php'; ?>
    <main class="main-content">
        <header class="main-header" style="justify-content: flex-start; padding-left: 5rem;">
            <a href="customer_view.php" style="text-decoration: none; color: var(--primary-black); display: flex; align-items: center; gap: 0.75rem; font-weight: 600;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Back to Dashboard
            </a>
        </header>

        <div class="content-wrapper animate__animated animate__fadeIn">
            <div class="profile-container">
                <div class="profile-sidebar">
                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($c['first_name'].' '.$c['last_name']); ?>&background=random&size=200" class="profile-avatar" alt="">
                    <div class="profile-meta">
                        <div>Created : <?php echo date('d/m/Y', strtotime($c['created_at'])); ?></div>
                        <div>Last Edited : <?php echo date('d/m/Y', strtotime($c['last_edited'])); ?></div>
                        <div style="margin-top: 0.5rem; font-weight: 600;">Active Loans : <?php echo $has_active_loans; ?></div>
                    </div>
                </div>

                <div class="profile-details">
                    <div class="detail-item"><span class="detail-label">First Name :</span> <span class="detail-value"><?php echo $c['first_name']; ?></span></div>
                    <div class="detail-item"><span class="detail-label">Middle Name :</span> <span class="detail-value"><?php echo $c['middle_name'] ?: 'None'; ?></span></div>
                    <div class="detail-item"><span class="detail-label">Last Name :</span> <span class="detail-value"><?php echo $c['last_name']; ?></span></div>
                    <div class="detail-item"><span class="detail-label">Nationality :</span> <span class="detail-value"><?php echo $c['nationality']; ?></span></div>
                    <div class="detail-item"><span class="detail-label">NIN :</span> <span class="detail-value"><?php echo $c['nin'] ?: 'N/A'; ?></span></div>
                    <div class="detail-item"><span class="detail-label">Phone Number :</span> <span class="detail-value"><?php echo $c['phone_number']; ?></span></div>
                    <div class="detail-item"><span class="detail-label">State of Origin :</span> <span class="detail-value"><?php echo $c['state_of_origin'] ?: 'N/A'; ?></span></div>
                    <div class="detail-item"><span class="detail-label">LGA :</span> <span class="detail-value"><?php echo $c['lga'] ?: 'N/A'; ?></span></div>
                    <div class="detail-item">
                        <span class="detail-label">Residential Address :</span> 
                        <span class="detail-value"><?php echo $c['residential_address']; ?></span>
                        <span class="not-verified-text">*<?php echo $c['address_status']; ?>*</span>
                    </div>
                    <div class="detail-item"><span class="detail-label">Account Number :</span> <span class="detail-value"><?php echo $c['account_number']; ?></span></div>
                </div>
            </div>

            <div class="profile-stats">
                <div class="p-stat-card">
                    <div class="p-stat-label">Loans Given</div>
                    <div class="p-stat-value">₦ <?php echo number_format($loans_given); ?></div>
                </div>
                <div class="p-stat-card">
                    <div class="p-stat-label">Total Savings</div>
                    <div class="p-stat-value">₦ <?php echo number_format($total_savings); ?></div>
                </div>
            </div>

            <div class="profile-actions">
                <a href="customer_edit.php?id=<?php echo $id; ?>" class="btn-profile">Edit</a>
                <button class="btn-profile" style="background: #E0E0E0;">Remove</button>
            </div>
        </div>
    </main>
</body>
</html>
