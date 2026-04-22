<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Savings Statistics - Vantage</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .stats-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem; }
        .btn-update { background: var(--primary-gradient); color: white; padding: 0.8rem 1.5rem; border-radius: 12px; text-decoration: none; font-weight: 600; font-size: 0.9rem; box-shadow: 0 10px 30px rgba(29, 78, 216, 0.18); transition: 0.3s; }
        .btn-update:hover { background: var(--primary-gradient-hover); transform: translateY(-2px); box-shadow: 0 14px 40px rgba(29, 78, 216, 0.22); }
        .chart-card { background: white; padding: 2.5rem; border-radius: 20px; box-shadow: var(--card-shadow); }
    </style>
</head>
<body class="app-container">
    <?php include 'includes/sidebar.php'; ?>
    <main class="main-content">
        <?php include 'includes/header.php'; ?>

        <div class="content-wrapper animate__animated animate__fadeIn">
            <div class="stats-header">
                <h1 style="font-weight: 700; font-size: 1.75rem;">Check Your Savings Statistics</h1>
                <a href="savings_update.php" class="btn-update">Update Savings</a>
            </div>

            <div class="kpi-row">
                <div class="kpi-card">
                    <div style="font-size: 0.9rem; font-weight: 600; color: var(--text-grey); margin-bottom: 1rem;">Total Savings Balance</div>
                    <div style="font-size: 2.25rem; font-weight: 800; color: var(--primary-orange); margin-bottom: 1.25rem;">₦ 34.5M</div>
                    <span style="background: var(--primary-grey); padding: 0.4rem 1rem; border-radius: 20px; font-size: 0.8rem; font-weight: 600; color: var(--text-grey);">Across All Accounts</span>
                </div>
                <div class="kpi-card">
                    <div style="font-size: 0.9rem; font-weight: 600; color: var(--text-grey); margin-bottom: 1rem;">Active Accounts</div>
                    <div style="font-size: 2.25rem; font-weight: 800; color: var(--primary-orange); margin-bottom: 1.25rem;">1,832</div>
                    <span style="background: var(--primary-grey); padding: 0.4rem 1rem; border-radius: 20px; font-size: 0.8rem; font-weight: 600; color: var(--text-grey);">Monthly Growth +12%</span>
                </div>
                <div class="kpi-card">
                    <div style="font-size: 0.9rem; font-weight: 600; color: var(--text-grey); margin-bottom: 1rem;">Deposits This Month</div>
                    <div style="font-size: 2.25rem; font-weight: 800; color: var(--primary-orange); margin-bottom: 1.25rem;">₦ 8.2M</div>
                    <span style="background: var(--primary-grey); padding: 0.4rem 1rem; border-radius: 20px; font-size: 0.8rem; font-weight: 600; color: var(--text-grey);">Per Account</span>
                </div>
            </div>

            <div class="chart-card">
                <div style="font-weight: 700; font-size: 1.1rem; margin-bottom: 0.5rem;">Monthly Savings Activity</div>
                <div style="color: var(--text-grey); font-size: 0.85rem; margin-bottom: 2.5rem;">Comparison of total deposits and withdrawals per month</div>
                <div style="height: 350px;">
                    <canvas id="savingsActivityChart"></canvas>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Common Chart Defaults
        Chart.defaults.font.family = "'Inter', sans-serif";
        Chart.defaults.color = '#666666';
        Chart.defaults.plugins.tooltip.padding = 12;
        Chart.defaults.plugins.tooltip.backgroundColor = 'rgba(0, 0, 0, 0.8)';
        Chart.defaults.plugins.tooltip.titleFont = { size: 14, weight: 'bold' };
        Chart.defaults.plugins.tooltip.bodyFont = { size: 13 };
        Chart.defaults.plugins.tooltip.cornerRadius = 8;

        const ctx = document.getElementById('savingsActivityChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Deposits',
                    data: [120, 145, 168, 195, 220, 245],
                    backgroundColor: '#1D4ED8',
                    borderRadius: 8,
                    barThickness: 25
                }, {
                    label: 'Withdrawals',
                    data: [45, 60, 61, 80, 95, 110],
                    backgroundColor: '#93C5FD',
                    borderRadius: 8,
                    barThickness: 25
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    duration: 2000,
                    easing: 'easeInOutQuart',
                    delay: (context) => context.dataIndex * 150
                },
                plugins: {
                    legend: { 
                        position: 'bottom', 
                        labels: { usePointStyle: true, padding: 25, font: { weight: '600' } } 
                    }
                },
                scales: {
                    y: { 
                        beginAtZero: true, 
                        grid: { borderDash: [5, 5], color: '#f0f0f0' },
                        ticks: { padding: 10 }
                    },
                    x: { 
                        grid: { display: false },
                        ticks: { padding: 10, font: { weight: '600' } }
                    }
                }
            }
        });
    </script>
</body>
</html>
