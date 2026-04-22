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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = $_POST['first_name'];
    $middle_name = $_POST['middle_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    
    $stmt = $pdo->prepare("UPDATE customers SET first_name = ?, middle_name = ?, last_name = ?, email = ?, phone_number = ?, residential_address = ? WHERE id = ?");
    if ($stmt->execute([$first_name, $middle_name, $last_name, $email, $phone, $address, $id])) {
        header("Location: customer_profile.php?id=$id&success=1");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Customer - <?php echo $c['first_name']; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="app-container">
    <?php include 'includes/sidebar.php'; ?>
    <main class="main-content">
        <?php include 'includes/header.php'; ?>
        
        <div class="content-wrapper animate__animated animate__fadeIn">
            <h1 class="page-title">Edit Customer Profile</h1>
            
            <form action="" method="POST" class="page-header-card" style="max-width: 800px;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                    <div class="form-group">
                        <label class="form-label">First Name</label>
                        <input type="text" name="first_name" class="form-control" value="<?php echo $c['first_name']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Middle Name</label>
                        <input type="text" name="middle_name" class="form-control" value="<?php echo $c['middle_name']; ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="last_name" class="form-control" value="<?php echo $c['last_name']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo $c['email']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo $c['phone_number']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Residential Address</label>
                        <textarea name="address" class="form-control" style="height: 100px;"><?php echo $c['residential_address']; ?></textarea>
                    </div>
                </div>
                <div style="margin-top: 2rem; text-align: center;">
                    <button type="submit" class="btn-primary" style="width: auto; padding: 0.8rem 3rem;">Save Changes</button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
