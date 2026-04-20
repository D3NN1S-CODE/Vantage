<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$customers = $pdo->query("SELECT id, customer_id, first_name, last_name FROM customers")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_id = $_POST['customer_id'];
    $amount = $_POST['amount'];
    $tenure = $_POST['tenure'];
    $interest_rate = 10.00;
    $interest_amount = ($amount * $interest_rate) / 100;
    $total_repayment = $amount + $interest_amount;
    $monthly_payment = $total_repayment / $tenure;
    $loan_id = 'L' . rand(100, 999);
    $disbursed_date = date('Y-m-d');

    $stmt = $pdo->prepare("INSERT INTO loans (loan_id, customer_id, amount, tenure, monthly_payment, total_repayment, remaining_balance, disbursed_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
    if ($stmt->execute([$loan_id, $customer_id, $amount, $tenure, $monthly_payment, $total_repayment, $total_repayment, $disbursed_date])) {
        $pdo->query("INSERT INTO transactions (type, customer_id, amount, reference_id, description) VALUES ('LOAN_DISBURSEMENT', $customer_id, $amount, '$loan_id', 'Loan Disbursed')");
        $pdo->query("INSERT INTO notifications (customer_id, title, message) VALUES ($customer_id, 'Loan Disbursed', 'Your loan of ₦" . number_format($amount) . " has been approved and disbursed.')");
        header("Location: loan_view.php?success=1");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Loan - Zircon Ledger</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .loan-layout { display: grid; grid-template-columns: 1fr 400px; gap: 3rem; align-items: start; }
        .form-card { background: white; padding: 3rem; border-radius: 20px; box-shadow: var(--card-shadow); }
        .summary-card { background: #fbfbfb; padding: 2.5rem; border-radius: 20px; border: 1px solid #f0f0f0; display: none; }
        .summary-card.show { display: block; animation: fadeIn 0.4s ease; }
        .summary-item { display: flex; justify-content: space-between; margin-bottom: 1.5rem; font-size: 0.95rem; }
        .summary-label { color: var(--text-grey); font-weight: 500; }
        .summary-value { font-weight: 700; color: var(--primary-black); }
        .summary-value.highlight { color: var(--primary-orange); }
        .btn-action { width: 100%; padding: 1.25rem; background: var(--primary-orange); color: white; border: none; border-radius: 12px; font-weight: 700; cursor: pointer; transition: 0.3s; margin-top: 2rem; }
        .btn-action:hover { transform: translateY(-2px); box-shadow: 0 4px 15px rgba(255, 102, 0, 0.2); }
        .schedule-table { width: 100%; margin-top: 2rem; border-collapse: collapse; font-size: 0.85rem; }
        .schedule-table td { padding: 1rem 0; border-bottom: 1px solid #eee; }
        .badge { padding: 0.3rem 0.75rem; border-radius: 6px; font-size: 0.7rem; font-weight: 700; }
        .badge-paid { background: #E8F5E9; color: #2E7D32; }
        .badge-due { background: #FFF8E1; color: #FBC02D; }
    </style>
</head>
<body class="app-container">
    <?php include 'includes/sidebar.php'; ?>
    <main class="main-content">
        <?php include 'includes/header.php'; ?>
        
        <div class="content-wrapper animate__animated animate__fadeIn">
            <div class="page-header-card" style="position: relative;">
                <h1>Create New Loan</h1>
                <p>Process a new loan application for a customer</p>
                <div class="search-controls">
                    <div class="search-box">
                        <div class="search-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="11" cy="11" r="7" stroke="#FF6600" stroke-width="2"/>
                                <path d="M20 20L16 16" stroke="#FF6600" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <input type="text" id="custSearch" placeholder="Search by customer name or loan ID..." autocomplete="off">
                    </div>
                </div>
                <div style="margin-top: 1rem; font-size: 0.85rem; color: var(--text-grey);">Showing 12 of 12 loans</div>
            </div>
            
            <form action="" method="POST" id="loanForm" class="loan-layout">
                <div class="form-card" style="border: 1px solid #eee;">
                    <div class="form-group" style="margin-bottom: 2.5rem;">
                        <label class="form-label" style="font-size: 1.5rem; font-weight: 400; margin-bottom: 1.5rem;">Amount (In Naira)</label>
                        <input type="number" id="amt" name="amount" class="form-control" placeholder="45000" required style="height: 70px; border-radius: 15px; font-size: 1.2rem; background: #E0E0E0; border: none;">
                    </div>

                    <div class="form-group" style="margin-bottom: 3rem;">
                        <label class="form-label" style="font-size: 1.5rem; font-weight: 400; margin-bottom: 1.5rem;">Tenure</label>
                        <div style="display: flex; gap: 1.5rem;">
                            <input type="number" id="ten" name="tenure" class="form-control" placeholder="3" style="flex: 0.4; height: 70px; border-radius: 15px; font-size: 1.2rem; background: #E0E0E0; border: none;" required>
                            <select class="form-control" style="flex: 1; height: 70px; border-radius: 15px; font-size: 1.2rem; background: #E0E0E0; border: none; appearance: auto; padding-right: 1.5rem;">
                                <option>Months</option>
                                <option>Years</option>
                            </select>
                        </div>
                    </div>

                    <div style="text-align: center;">
                        <button type="button" class="btn-action" onclick="showSummary()" style="width: auto; padding: 1rem 4rem; border-radius: 30px; font-size: 1.1rem;">Calculate Loan</button>
                    </div>
                </div>

                <div id="summaryCard" class="summary-card" style="background: #E0E0E0; border: none; padding: 2rem;">
                    <h3 style="margin-top:0; font-weight: 700; font-size: 1.1rem; margin-bottom: 2rem;">Loan Calculation Summary</h3>
                    <div class="summary-item"><span class="summary-label">Loan Amount:</span><span class="summary-value highlight" id="sAmt" style="color: var(--primary-orange);">₦0</span></div>
                    <div class="summary-item"><span class="summary-label">Tenure:</span><span class="summary-value" id="sTen">0 months</span></div>
                    <div class="summary-item"><span class="summary-label">Interest (10%):</span><span class="summary-value highlight" id="sInt" style="color: var(--primary-orange);">₦0</span></div>
                    <div class="summary-item" style="border-top: 1px solid #ccc; padding-top: 1.5rem; margin-top: 1rem;"><span class="summary-label">Total Repayment:</span><span class="summary-value highlight" id="sTot" style="color: var(--primary-orange);">₦0</span></div>
                    <div class="summary-item" style="background: #fff; padding: 1.25rem; border-radius: 12px; border: 2px solid var(--primary-orange); margin-top: 1.5rem;">
                        <span class="summary-label" style="color: var(--primary-black); font-weight: 700;">Monthly Payment:</span>
                        <span class="summary-value highlight" id="sMon" style="color: var(--primary-orange);">₦0/mo</span>
                    </div>

                    <div style="margin-top: 2.5rem;">
                        <h4 style="font-weight: 700; font-size: 0.9rem; margin-bottom: 1.5rem;">Payment Schedule</h4>
                        <table class="schedule-table" id="schedTable"></table>
                    </div>
                </div>
            </form>
            <div id="createBtnContainer" style="text-align: right; margin-top: 2rem; display: none;">
                <button type="submit" form="loanForm" class="btn-action" style="width: auto; padding: 1rem 5rem; border-radius: 30px; font-size: 1.1rem;">Create Loan</button>
            </div>
        </div>
    </main>

    <script>
        function showSummary() {
            const amount = parseFloat(document.getElementById('amt').value) || 0;
            const tenure = parseInt(document.getElementById('ten').value) || 0;
            if (amount <= 0 || tenure <= 0) return alert("Please enter valid amount and tenure.");
            
            const interest = amount * 0.10;
            const total = amount + interest;
            const monthly = total / tenure;

            document.getElementById('sAmt').innerText = '₦' + amount.toLocaleString();
            document.getElementById('sTen').innerText = tenure + ' months';
            document.getElementById('sInt').innerText = '₦' + interest.toLocaleString();
            document.getElementById('sTot').innerText = '₦' + total.toLocaleString();
            document.getElementById('sMon').innerText = '₦' + monthly.toLocaleString() + '/mo';

            const table = document.getElementById('schedTable');
            table.innerHTML = '';
            for (let i = 1; i <= Math.min(tenure, 3); i++) {
                table.innerHTML += `<tr>
                    <td><div style="font-weight: 700;">Month ${i}</div><div style="font-size: 0.7rem; color: #999;">${new Date(new Date().setMonth(new Date().getMonth()+i)).toLocaleDateString()}</div></td>
                    <td style="text-align: right; font-weight: 700;">₦${monthly.toLocaleString()}</td>
                    <td style="text-align: right;"><span class="badge ${i===1?'badge-paid':'badge-due'}">${i===1?'PAID':'DUE'}</span></td>
                </tr>`;
            }
            if (tenure > 3) table.innerHTML += `<tr><td colspan="3" style="text-align: center; color: #999; padding: 1rem;">... and ${tenure-3} more months</td></tr>`;

            document.getElementById('summaryCard').classList.add('show');
            document.getElementById('createBtnContainer').style.display = 'block';
        }
    </script>
</body>
</html>
