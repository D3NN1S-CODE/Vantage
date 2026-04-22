<?php
session_start();
require_once 'config/db.php';

// If already logged in, the "Go to Dashboard" button will naturally lead to dashboard.php
// But we can also check here if we want to redirect immediately, 
// though the user asked for a landing page *before* sign in.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Vantage</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body.landing-page {
            background-color: #FFFFFF;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
        }

        .landing-header {
            padding: 2rem 5rem;
        }

        .landing-brand {
            font-weight: 900;
            font-size: 1.75rem;
            letter-spacing: -0.5px;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .landing-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 0 2rem;
        }

        .landing-title {
            font-size: 4.5rem;
            font-weight: 800;
            color: #000000;
            margin: 0;
            line-height: 1.1;
            text-transform: uppercase;
            letter-spacing: -1px;
        }

        .landing-subtitle {
            font-size: 1.25rem;
            color: #000000;
            margin-top: 1.5rem;
            margin-bottom: 4rem;
            max-width: 600px;
            font-weight: 500;
        }

        .btn-go-dashboard {
            background: var(--primary-gradient);
            color: #FFFFFF;
            padding: 1.25rem 4rem;
            border-radius: 25px;
            text-decoration: none;
            font-size: 1.25rem;
            font-weight: 700;
            text-transform: uppercase;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(29, 78, 216, 0.25);
        }

        .btn-go-dashboard:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(29, 78, 216, 0.35);
            background: var(--primary-gradient-hover);
        }

        @media (max-width: 768px) {
            .landing-title { font-size: 2.5rem; }
            .landing-header { padding: 1.5rem 2rem; }
        }
    </style>
</head>
<body class="landing-page">
    <header class="landing-header">
        <div class="landing-brand">Vantage</div>
    </header>

    <main class="landing-content">
        <h1 class="landing-title">WELCOME TO<br>VANTAGE</h1>
        <p class="landing-subtitle">
            Allowing efficiency in logging of<br>
            customer, loans, and savings information
        </p>
        <a href="login.php" class="btn-go-dashboard">GO TO DASHBOARD</a>
    </main>
</body>
</html>
