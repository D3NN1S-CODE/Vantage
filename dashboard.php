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
    <title>Dashboard - Vantage</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .kpi-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-bottom: 3rem; }
        .kpi-card { background: white; padding: 2rem; border-radius: 16px; box-shadow: var(--card-shadow); text-align: center; transition: transform 0.3s ease; }
        .kpi-card:hover { transform: translateY(-5px); }
        .kpi-label { font-size: 1rem; color: var(--text-grey); margin-bottom: 1rem; }
        .kpi-value { font-size: 2rem; font-weight: 700; color: var(--primary-orange); margin-bottom: 1rem; }
        .kpi-subtext { display: inline-block; padding: 0.4rem 1rem; background: var(--primary-grey); border-radius: 20px; font-size: 0.85rem; color: var(--text-grey); }
        
        .chart-section { display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; }
        .chart-container { background: white; padding: 2rem; border-radius: 16px; box-shadow: var(--card-shadow); overflow: hidden; }
        .section-title { font-size: 1.25rem; font-weight: 600; margin-bottom: 1.5rem; }
        .chart-canvas-wrap { position: relative; width: 100%; height: 320px; min-height: 320px; max-height: 320px; }
        .chart-canvas-wrap.small { height: 240px; min-height: 240px; max-height: 240px; }
        .chart-canvas-wrap canvas { width: 100% !important; height: 100% !important; display: block; }
        
        .risk-legend { margin-top: 1.5rem; font-size: 0.85rem; color: var(--text-grey); text-align: left; }
        .risk-item { margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem; }
        .dot { width: 10px; height: 10px; border-radius: 50%; }
    </style>
</head>
<body class="app-container">
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">
        <?php include 'includes/header.php'; ?>

        <div class="content-wrapper animate__animated animate__fadeIn">
            
            <!-- KPI Cards -->
            <div class="kpi-row">
                <div class="kpi-card">
                    <div class="kpi-label">Total Customers</div>
                    <div class="kpi-value">2,450</div>
                    <div class="kpi-subtext">Monthly Growth +12%</div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-label">Total Savings</div>
                    <div class="kpi-value">₦ 34.5M</div>
                    <div class="kpi-subtext">Monthly Growth +12%</div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-label">Active Loans</div>
                    <div class="kpi-value">₦ 12M</div>
                    <div class="kpi-subtext">Monthly Growth +12%</div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="chart-section">
                <div class="chart-container">
                    <div class="section-title">Check Your Statistics</div>
                    <p style="font-size: 0.9rem; color: var(--text-grey); margin-top: -1rem; margin-bottom: 2rem;">Monthly Customer, Loan & Savings Trend</p>
                    <div class="chart-canvas-wrap">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>

                <div class="chart-container">
                    <div class="section-title">Active Loan Risk Distribution</div>
                    <p style="font-size: 0.85rem; color: var(--text-grey); margin-top: -1rem; margin-bottom: 1.5rem;">Breakdown of active loans by risk category</p>
                    <div class="chart-canvas-wrap small">
                        <canvas id="riskChart"></canvas>
                    </div>
                    <div class="risk-legend">
                        <div class="risk-item"><span class="dot" style="background: #4CAF50;"></span> Low Risk (60%) - Good credit history, stable income</div>
                        <div class="risk-item"><span class="dot" style="background: #FFC107;"></span> Medium Risk (25%) - Fair credit, requires monitoring</div>
                        <div class="risk-item"><span class="dot" style="background: #F44336;"></span> High Risk (15%) - Poor credit, close attention needed</div>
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
        Chart.defaults.plugins.tooltip.displayColors = true;
        Chart.defaults.devicePixelRatio = 1;

        // Trend Chart (Bar)
        const trendCtx = document.getElementById('trendChart').getContext('2d');
        new Chart(trendCtx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [
                    { 
                        label: 'Customers', 
                        data: [180, 210, 240, 280, 310, 350], 
                        backgroundColor: '#1D4ED8',
                        borderRadius: 8,
                        barThickness: 20
                    },
                    { 
                        label: 'Loans', 
                        data: [50, 52, 60, 65, 70, 85], 
                        backgroundColor: '#0EA5E9',
                        borderRadius: 8,
                        barThickness: 20
                    },
                    { 
                        label: 'Savings', 
                        data: [140, 145, 160, 175, 190, 210], 
                        backgroundColor: '#93C5FD',
                        borderRadius: 8,
                        barThickness: 20
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 0 },
                resizeDelay: 150,
                plugins: { 
                    legend: { 
                        position: 'bottom',
                        labels: { usePointStyle: true, padding: 20, font: { weight: '600' } }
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

        // Risk Chart (Donut)
        const riskCtx = document.getElementById('riskChart').getContext('2d');
        new Chart(riskCtx, {
            type: 'doughnut',
            data: {
                labels: ['Low Risk', 'Medium Risk', 'High Risk'],
                datasets: [{
                    data: [60, 25, 15],
                    backgroundColor: ['#4CAF50', '#FFC107', '#F44336'],
                    borderWidth: 0,
                    cutout: '75%',
                    hoverOffset: 15
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 0 },
                resizeDelay: 150,
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (context) => ` ${context.label}: ${context.raw}%`
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
