<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_id = (int)($_POST['customer_id'] ?? 0);
    $amount = (float)($_POST['amount'] ?? 0);
    $tenure_input = (int)($_POST['tenure'] ?? 0);
    $tenure_unit = $_POST['tenure_unit'] ?? 'Months';
    $tenure_months = $tenure_unit === 'Years' ? ($tenure_input * 12) : $tenure_input;

    if ($customer_id <= 0 || $amount <= 0 || $tenure_months <= 0) {
        $error = "Please enter a valid customer, amount and tenure.";
    } else {
        $interest_rate = 10.00;
        $monthly_rate = ($interest_rate / 100) / 12;
        $pow = pow(1 + $monthly_rate, $tenure_months);
        $monthly_payment = $monthly_rate > 0 ? ($amount * $monthly_rate * $pow) / ($pow - 1) : ($amount / $tenure_months);
        $total_repayment = $monthly_payment * $tenure_months;

        do {
            $loan_id = 'L' . rand(100, 999);
            $exists = $pdo->prepare("SELECT COUNT(*) FROM loans WHERE loan_id = ?");
            $exists->execute([$loan_id]);
        } while ((int)$exists->fetchColumn() > 0);

    $disbursed_date = date('Y-m-d');

        $stmt = $pdo->prepare("INSERT INTO loans (loan_id, customer_id, amount, tenure, interest_rate, monthly_payment, total_repayment, remaining_balance, disbursed_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
        if ($stmt->execute([$loan_id, $customer_id, $amount, $tenure_months, $interest_rate, $monthly_payment, $total_repayment, $total_repayment, $disbursed_date])) {
            $pdo->prepare("INSERT INTO transactions (type, customer_id, amount, reference_id, description) VALUES (?, ?, ?, ?, ?)")
                ->execute(['LOAN_DISBURSEMENT', $customer_id, $amount, $loan_id, 'Loan Disbursed']);
            $pdo->prepare("INSERT INTO notifications (customer_id, title, message) VALUES (?, ?, ?)")
                ->execute([$customer_id, 'Loan Disbursed', 'Your loan of ₦' . number_format($amount) . ' has been approved and disbursed.']);
            header("Location: loan_view.php?success=1");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Loan - Vantage</title>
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
        .btn-action { width: 100%; padding: 1.25rem; background: var(--primary-gradient); color: white; border: none; border-radius: 12px; font-weight: 700; cursor: pointer; transition: 0.3s; margin-top: 2rem; box-shadow: 0 10px 30px rgba(29, 78, 216, 0.18); }
        .btn-action:hover { transform: translateY(-2px); background: var(--primary-gradient-hover); box-shadow: 0 14px 40px rgba(29, 78, 216, 0.22); }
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
                <a href="loan_view.php" class="btn-create-header">View All Loans</a>
            </div>
            
            <form action="" method="POST" id="loanForm" class="loan-layout">
                <div class="form-card" style="border: 1px solid #eee;">
                    <?php if (!empty($error)): ?>
                        <div style="background: #FFEBEE; color: #D32F2F; padding: 1rem 1.25rem; border-radius: 12px; font-weight: 700; margin-bottom: 2rem;">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <div class="form-group" style="margin-bottom: 2.5rem;">
                        <label class="form-label" style="font-size: 1.5rem; font-weight: 400; margin-bottom: 1.5rem;">Customer</label>
                        <input type="hidden" name="customer_id" id="selectedCustomerId" value="">
                        <div class="search-box">
                            <div class="search-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="11" cy="11" r="7" stroke="var(--primary-blue)" stroke-width="2"/>
                                    <path d="M20 20L16 16" stroke="var(--primary-blue)" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                            </div>
                            <input type="text" id="customerSearch" class="form-control search-input" data-type="customers" data-pick-target="#selectedCustomerId" placeholder="Search customer by name, ID or account number..." autocomplete="off" required style="height: 70px; border-radius: 15px; font-size: 1.05rem; background: #E0E0E0; border: none; padding-left: 3.5rem;">
                            <div class="search-suggestions"></div>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 2.5rem;">
                        <label class="form-label" style="font-size: 1.5rem; font-weight: 400; margin-bottom: 1.5rem;">Amount (In Naira)</label>
                        <input type="number" id="amt" name="amount" class="form-control" placeholder="45000" required style="height: 70px; border-radius: 15px; font-size: 1.2rem; background: #E0E0E0; border: none;">
                    </div>

                    <div class="form-group" style="margin-bottom: 3rem;">
                        <label class="form-label" style="font-size: 1.5rem; font-weight: 400; margin-bottom: 1.5rem;">Tenure</label>
                        <div style="display: flex; gap: 1.5rem;">
                            <input type="number" id="ten" name="tenure" class="form-control" placeholder="3" style="flex: 1; height: 70px; border-radius: 15px; font-size: 1.2rem; background: #E0E0E0; border: none;" min="1" required>
                            <select id="tenUnit" name="tenure_unit" class="form-control" style="flex: 1; height: 70px; border-radius: 15px; font-size: 1.1rem; background: #E0E0E0; border: none; padding: 0 1.25rem;">
                                <option value="Months">Months</option>
                                <option value="Years">Years</option>
                            </select>
                        </div>
                    </div>

                    <div style="display: flex; justify-content: center; width: 100%;">
                        <button type="button" class="btn-action" onclick="showSummary()" style="width: min(420px, 100%); padding: 1rem 4rem; border-radius: 30px; font-size: 1.1rem; display: block; margin: 0 auto;">Calculate Loan</button>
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
            const customerId = parseInt(document.getElementById('selectedCustomerId').value || '0', 10) || 0;
            if (customerId <= 0) return alert("Please search and select a customer.");

            const amount = parseFloat(document.getElementById('amt').value) || 0;
            const tenureInput = parseInt(document.getElementById('ten').value) || 0;
            const unit = document.getElementById('tenUnit').value;
            const months = unit === 'Years' ? (tenureInput * 12) : tenureInput;
            if (amount <= 0 || months <= 0) return alert("Please enter valid amount and tenure.");
            
            const annualRate = 0.10;
            const monthlyRate = annualRate / 12;
            const pow = Math.pow(1 + monthlyRate, months);
            const monthly = monthlyRate > 0 ? (amount * monthlyRate * pow) / (pow - 1) : (amount / months);
            const total = monthly * months;
            const interest = total - amount;

            document.getElementById('sAmt').innerText = '₦' + amount.toLocaleString();
            document.getElementById('sTen').innerText = months + ' months';
            document.getElementById('sInt').innerText = '₦' + Math.round(interest).toLocaleString();
            document.getElementById('sTot').innerText = '₦' + Math.round(total).toLocaleString();
            document.getElementById('sMon').innerText = '₦' + monthly.toLocaleString() + '/mo';

            const table = document.getElementById('schedTable');
            table.innerHTML = '';
            const visible = Math.min(months, 6);
            for (let i = 1; i <= visible; i++) {
                table.innerHTML += `<tr>
                    <td><div style="font-weight: 700;">Month ${i}</div><div style="font-size: 0.7rem; color: #999;">${new Date(new Date().setMonth(new Date().getMonth()+i)).toLocaleDateString()}</div></td>
                    <td style="text-align: right; font-weight: 700;">₦${monthly.toLocaleString()}</td>
                    <td style="text-align: right;"><span class="badge ${i===1?'badge-paid':'badge-due'}">${i===1?'PAID':'DUE'}</span></td>
                </tr>`;
            }
            if (months > visible) table.innerHTML += `<tr><td colspan="3" style="text-align: center; color: #999; padding: 1rem;">... and ${months-visible} more months</td></tr>`;

            document.getElementById('summaryCard').classList.add('show');
            document.getElementById('createBtnContainer').style.display = 'block';
        }

        document.addEventListener('DOMContentLoaded', () => {
            const customerSearch = document.getElementById('customerSearch');
            const selectedCustomerId = document.getElementById('selectedCustomerId');
            if (!customerSearch || !selectedCustomerId) return;

            customerSearch.addEventListener('input', () => {
                selectedCustomerId.value = '';
            });
        });
    </script>
</body>
</html>
