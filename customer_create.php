<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect and sanitize input
    $customer_id = 'C' . rand(100, 999);
    $first_name = $_POST['first_name'];
    $middle_name = $_POST['middle_name'] ?? '';
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $nationality = $_POST['nationality'];
    $nin = $_POST['nin'] ?? null;
    $state = $_POST['state'] ?? null;
    $lga = $_POST['lga'] ?? null;
    $address = $_POST['address'];
    $account_number = $_POST['account_number'] ?? '002' . rand(1000000, 9999999);

    $stmt = $pdo->prepare("INSERT INTO customers (customer_id, first_name, middle_name, last_name, email, phone_number, nationality, nin, state_of_origin, lga, residential_address, account_number) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    if ($stmt->execute([$customer_id, $first_name, $middle_name, $last_name, $email, $phone, $nationality, $nin, $state, $lga, $address, $account_number])) {
        $customer_id_pk = $pdo->lastInsertId();
        $pdo->query("INSERT INTO savings (customer_id, balance) VALUES ($customer_id_pk, 0.00)");
        $pdo->query("INSERT INTO notifications (customer_id, title, message) VALUES ($customer_id_pk, 'Profile Created', 'New customer profile for $first_name $last_name has been created successfully.')");
        header("Location: customer_view.php?success=1");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Customer - Zircon Ledger</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .form-card { background: white; padding: 3rem; border-radius: 20px; box-shadow: var(--card-shadow); max-width: 1000px; margin: 0 auto; }
        .form-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; margin-bottom: 2rem; }
        .form-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; margin-bottom: 2rem; }
        .section-box { background: #fbfbfb; padding: 2.5rem; border-radius: 15px; border: 1px solid #f0f0f0; margin-bottom: 2rem; display: none; }
        .section-box.show { display: block; animation: slideDown 0.4s ease; }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        .upload-area { border: 2px dashed #ddd; padding: 2.5rem; border-radius: 15px; text-align: center; background: #fff; cursor: pointer; transition: 0.3s; }
        .upload-area:hover { border-color: var(--primary-orange); background: rgba(255, 102, 0, 0.02); }
        .btn-save { width: 100%; padding: 1.25rem; background: var(--primary-orange); color: white; border: none; border-radius: 12px; font-weight: 700; cursor: pointer; font-size: 1rem; box-shadow: 0 4px 15px rgba(255, 102, 0, 0.2); transition: 0.3s; }
        .btn-save:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(255, 102, 0, 0.3); }
        .form-label { font-weight: 600; color: #333; margin-bottom: 0.75rem; display: block; }
    </style>
</head>
<body class="app-container">
    <?php include 'includes/sidebar.php'; ?>
    <main class="main-content">
        <?php include 'includes/header.php'; ?>
        
        <div class="content-wrapper animate__animated animate__fadeIn">
            <h1 style="font-weight: 700; font-size: 1.75rem; margin-bottom: 2.5rem;">Create a new customer profile</h1>
            
            <form action="" method="POST" class="form-card">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">First Name <span style="color:red">*</span></label>
                        <input type="text" name="first_name" class="form-control" placeholder="John" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Middle Name (Optional)</label>
                        <input type="text" name="middle_name" class="form-control" placeholder="Michael">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Last Name <span style="color:red">*</span></label>
                        <input type="text" name="last_name" class="form-control" placeholder="Smith" required>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 2.5rem;">
                    <label class="form-label">Nationality <span style="color:red">*</span></label>
                    <select name="nationality" id="natSelect" class="form-control" required onchange="handleNationality()">
                        <option value="">Select your nationality</option>
                        <option value="Nigerian">Nigerian</option>
                        <option value="Non-Nigerian">Non-Nigerian</option>
                    </select>
                </div>

                <!-- Nigerian Specific Info -->
                <div id="nigerianBox" class="section-box">
                    <h3 style="color: #2E7D32; font-weight: 700; font-size: 1rem; margin-bottom: 2rem;">Nigerian Citizen Information</h3>
                    <div class="form-group" style="margin-bottom: 1.5rem;">
                        <label class="form-label">National Identification Number (NIN) <span style="color:red">*</span></label>
                        <input type="text" name="nin" class="form-control" placeholder="123456789">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">State of Origin <span style="color:red">*</span></label>
                            <select name="state" class="form-control"><option value="">Select state</option><option value="Lagos">Lagos</option></select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">LGA <span style="color:red">*</span></label>
                            <select name="lga" class="form-control"><option value="">Select LGA</option></select>
                        </div>
                    </div>
                </div>

                <!-- Non-Nigerian Specific Info -->
                <div id="nonNigerianBox" class="section-box">
                    <h3 style="color: var(--primary-orange); font-weight: 700; font-size: 1rem; margin-bottom: 2rem;">Legal Documentation</h3>
                    <div class="form-group">
                        <label class="form-label">Legal Identification Document <span style="color:red">*</span></label>
                        <div class="upload-area">
                            <p style="margin:0; font-size: 0.9rem; color: var(--text-grey);">Please upload a valid government-issued ID (Passport, Driver's License, etc.)</p>
                            <button type="button" style="margin-top: 1.5rem; background: #fff; border: 1.5px solid #eee; padding: 0.75rem 1.5rem; border-radius: 10px; font-weight: 600;">Choose file</button>
                        </div>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 2.5rem;">
                    <label class="form-label">Residential Address <span style="color:red">*</span> <span style="background: #FFEBEE; color: #D32F2F; font-size: 0.65rem; padding: 0.2rem 0.6rem; border-radius: 5px; font-weight: 700; margin-left: 0.5rem;">NOT VERIFIED</span></label>
                    <textarea name="address" class="form-control" placeholder="Enter your full residential address" style="height: 100px; resize: none;" required></textarea>
                </div>

                <div class="form-group" style="margin-bottom: 3rem;">
                    <label class="form-label">Passport-Sized Photo <span style="color:red">*</span></label>
                    <div class="upload-area">
                        <p style="margin:0; font-size: 0.9rem; color: var(--text-grey);">Please upload a recent passport-sized photograph</p>
                        <button type="button" style="margin-top: 1.5rem; background: #fff; border: 1.5px solid #eee; padding: 0.75rem 1.5rem; border-radius: 10px; font-weight: 600;">Choose file</button>
                    </div>
                </div>

                <button type="submit" class="btn-save">Save Profile</button>
            </form>
        </div>
    </main>

    <script>
        function handleNationality() {
            const val = document.getElementById('natSelect').value;
            const nig = document.getElementById('nigerianBox');
            const non = document.getElementById('nonNigerianBox');
            
            nig.classList.remove('show');
            non.classList.remove('show');
            
            if (val === 'Nigerian') nig.classList.add('show');
            if (val === 'Non-Nigerian') non.classList.add('show');
        }
    </script>
</body>
</html>
