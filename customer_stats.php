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
    <title>Customer Statistics - Vantage</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .stats-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem; }
        .btn-create { background: var(--primary-gradient); color: white; padding: 0.8rem 1.5rem; border-radius: 12px; text-decoration: none; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem; box-shadow: 0 10px 30px rgba(29, 78, 216, 0.18); transition: 0.3s; }
        .btn-create:hover { background: var(--primary-gradient-hover); transform: translateY(-2px); box-shadow: 0 14px 40px rgba(29, 78, 216, 0.22); }
        .chart-grid { display: grid; grid-template-columns: 1fr; gap: 2.5rem; }
        .chart-card { background: white; padding: 2.5rem; border-radius: 20px; box-shadow: var(--card-shadow); }
        .chart-title { font-weight: 700; font-size: 1.1rem; margin-bottom: 0.5rem; }
        .chart-subtitle { color: var(--text-grey); font-size: 0.85rem; margin-bottom: 2.5rem; }
        .growth-indicator { display: flex; gap: 2rem; margin-top: 2rem; border-top: 1px solid #f0f0f0; padding-top: 2rem; }
        .growth-item { text-align: center; }
        .growth-value { font-size: 1.5rem; font-weight: 700; color: var(--primary-orange); }
        .growth-label { font-size: 0.8rem; color: var(--text-grey); margin-top: 0.25rem; }
    </style>
</head>
<body class="app-container">
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">
        <?php include 'includes/header.php'; ?>

        <div class="content-wrapper animate__animated animate__fadeIn">
            <div class="stats-header">
                <div>
                    <h1 style="font-weight: 700; font-size: 1.75rem; margin-bottom: 0.5rem;">Check Your Customer Statistics</h1>
                </div>
                <a href="customer_create.php" class="btn-create">
                    <span>Create New Customer</span>
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 3.33334V12.6667" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.33331 8H12.6666" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </div>

            <div class="kpi-row">
                <div class="kpi-card">
                    <div style="font-size: 0.9rem; font-weight: 600; color: var(--text-grey); margin-bottom: 1rem;">Total Registered Customers</div>
                    <div style="font-size: 2.25rem; font-weight: 800; color: var(--primary-orange); margin-bottom: 1.25rem;">2,450</div>
                    <span style="background: var(--primary-grey); padding: 0.4rem 1rem; border-radius: 20px; font-size: 0.8rem; font-weight: 600; color: var(--text-grey);">Monthly Growth +12%</span>
                </div>
                <div class="kpi-card">
                    <div style="font-size: 0.9rem; font-weight: 600; color: var(--text-grey); margin-bottom: 1rem;">New Customers (This Month)</div>
                    <div style="font-size: 2.25rem; font-weight: 800; color: var(--primary-orange); margin-bottom: 1.25rem;">285</div>
                    <span style="background: var(--primary-grey); padding: 0.4rem 1rem; border-radius: 20px; font-size: 0.8rem; font-weight: 600; color: var(--text-grey);">Monthly Growth +12%</span>
                </div>
                <div class="kpi-card">
                    <div style="font-size: 0.9rem; font-weight: 600; color: var(--text-grey); margin-bottom: 1rem;">Retention Rate</div>
                    <div style="font-size: 2.25rem; font-weight: 800; color: var(--primary-orange); margin-bottom: 1.25rem;">94.2%</div>
                    <span style="background: var(--primary-grey); padding: 0.4rem 1rem; border-radius: 20px; font-size: 0.8rem; font-weight: 600; color: var(--text-grey);">Monthly Growth +12%</span>
                </div>
            </div>

            <div class="chart-grid">
                <div class="chart-card">
                    <div class="chart-title">Customer Geographic Distribution (Q3 FY24)</div>
                    <div class="chart-subtitle">Total customers by state showing previous quarter vs current quarter growth</div>
                    <div style="height: 350px;">
                        <canvas id="geoChart"></canvas>
                    </div>
                    <div class="growth-indicator">
                        <div class="growth-item">
                            <div class="growth-value">+25%</div>
                            <div class="growth-label">Lagos Growth</div>
                        </div>
                        <div class="growth-item">
                            <div class="growth-value">+18%</div>
                            <div class="growth-label">Rivers Growth</div>
                        </div>
                    </div>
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

        const ctx = document.getElementById('geoChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Lagos', 'Abuja', 'Rivers', 'Kaduna', 'Kano'],
                datasets: [{
                    label: 'Previous Quarter',
                    data: [75, 45, 30, 25, 20],
                    backgroundColor: '#E0E0E0',
                    borderRadius: 8,
                    barThickness: 30
                }, {
                    label: 'Current Quarter',
                    data: [120, 55, 48, 32, 28],
                    backgroundColor: '#1D4ED8',
                    borderRadius: 8,
                    barThickness: 30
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
                        position: 'top',
                        align: 'end',
                        labels: { usePointStyle: true, pointStyle: 'circle', padding: 20, font: { family: 'Inter', size: 12, weight: '600' } }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + context.raw + 'M customers';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [5, 5], color: '#f0f0f0' },
                        ticks: { font: { family: 'Inter' }, callback: function(value) { return value + 'M'; } }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { family: 'Inter', weight: '600' } }
                    }
                }
            }
        });
    </script>
</body>
</html>
