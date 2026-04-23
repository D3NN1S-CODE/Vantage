<?php
function env_value($key, $default = null) {
    $value = getenv($key);
    if ($value === false || $value === '') {
        return $default;
    }

    return $value;
}

function fail_with_database_message($message) {
    $isProduction = strtolower((string) env_value('APP_ENV', 'local')) === 'production';

    if ($isProduction) {
        die('Database configuration error: ' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));
    }

    die('Connection failed: ' . $message);
}

function database_config() {
    $databaseUrl = env_value('DATABASE_URL');
    if ($databaseUrl) {
        $parts = parse_url($databaseUrl);

        if ($parts && isset($parts['host']) && in_array($parts['scheme'] ?? '', ['mysql', 'mysql2'], true)) {
            return [
                'host' => $parts['host'],
                'port' => isset($parts['port']) ? (string) $parts['port'] : '3306',
                'dbname' => isset($parts['path']) ? ltrim($parts['path'], '/') : 'vantage_ledger',
                'username' => $parts['user'] ?? 'root',
                'password' => $parts['pass'] ?? '',
            ];
        }
    }

    return [
        'host' => env_value('DB_HOST', 'localhost'),
        'port' => env_value('DB_PORT', '3306'),
        'dbname' => env_value('DB_NAME', 'vantage_ledger'),
        'username' => env_value('DB_USER', 'root'),
        'password' => env_value('DB_PASS', ''),
    ];
}

$config = database_config();
$dsn = sprintf(
    'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
    $config['host'],
    $config['port'],
    $config['dbname']
);

try {
    $pdo = new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    try {
        $shouldSeedDemoData = strtolower((string) env_value('SEED_DEMO_DATA', env_value('APP_ENV', 'local') === 'production' ? '0' : '1'));
        $shouldSeedDemoData = in_array($shouldSeedDemoData, ['1', 'true', 'yes', 'on'], true);

        if (!$shouldSeedDemoData) {
            return;
        }

        $hasCustomersTable = $pdo->query("SHOW TABLES LIKE 'customers'")->fetchColumn();
        if ($hasCustomersTable) {
            $hasAdminsTable = $pdo->query("SHOW TABLES LIKE 'admins'")->fetchColumn();
            if ($hasAdminsTable) {
                $demoEmail = 'random@gmail.com';
                $demoExists = $pdo->prepare("SELECT COUNT(*) FROM admins WHERE email = ?");
                $demoExists->execute([$demoEmail]);
                if ((int)$demoExists->fetchColumn() === 0) {
                    $demoPassHash = password_hash('123456789', PASSWORD_BCRYPT);
                    $pdo->prepare("INSERT INTO admins (full_name, email, password) VALUES (?, ?, ?)")
                        ->execute(['Demo Admin', $demoEmail, $demoPassHash]);
                }
            }

            $customerCount = (int)$pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();
            if ($customerCount === 0) {
                $pdo->beginTransaction();

                $seedCustomers = [
                    ['C001','Adebayo','', 'Okonkwo','adebayo.okonkwo@email.com','+234 803 456 7890','Nigerian','1234567890','Lagos','Eti-Osa','Lekki Phase 1, Lagos','NOT VERIFIED','0123456789','2023-05-12 10:30:00'],
                    ['C002','Chioma','', 'Nwankwo','chioma.nwankwo@email.com','+234 805 123 4567','Nigerian','2345678901','FCT','Wuse','Wuse 2, Abuja','VERIFIED','0234567890','2023-08-20 15:10:00'],
                    ['C003','Ibrahim','', 'Musa','ibrahim.musa@email.com','+234 807 890 1234','Nigerian','3456789012','Kaduna','Kaduna North','Barnawa, Kaduna','NOT VERIFIED','0345678901','2023-11-15 09:20:00'],
                    ['C004','Ngozi','', 'Eze','ngozi.eze@email.com','+234 810 234 5678','Nigerian','4567890123','Enugu','Enugu North','Independence Layout, Enugu','VERIFIED','0456789012','2024-01-10 11:45:00'],
                    ['C005','Yusuf','', 'Abdullahi','yusuf.abdullahi@email.com','+234 812 345 6789','Nigerian','5678901234','Kano','Kano Municipal','Nasarawa GRA, Kano','VERIFIED','0567890123','2023-07-25 13:00:00'],
                    ['C006','Blessing','', 'Okeke','blessing.okeke@email.com','+234 813 456 7890','Nigerian','6789012345','Enugu','Enugu South','Achara Layout, Enugu','NOT VERIFIED','0678901234','2023-09-03 08:05:00'],
                    ['C007','Mohammed','', 'Ali','mohammed.ali@email.com','+234 814 567 8901','Nigerian','7890123456','Kano','Gwale','Gwale, Kano','VERIFIED','0789012345','2024-02-14 14:30:00'],
                    ['C008','Funke','', 'Adeyemi','funke.adeyemi@email.com','+234 815 678 9012','Nigerian','8901234567','Lagos','Ikeja','Alausa, Ikeja, Lagos','VERIFIED','0890123456','2023-06-18 16:05:00'],
                    ['C009','Chukwudi','', 'Obi','chukwudi.obi@email.com','+234 816 789 0123','Nigerian','9012345678','Enugu','Enugu East','Trans-Ekulu, Enugu','NOT VERIFIED','0901234567','2023-12-08 12:15:00'],
                    ['C010','Aisha','', 'Bello','aisha.bello@email.com','+234 817 890 1234','Nigerian','0123456789','FCT','Garki','Area 3, Garki, Abuja','VERIFIED','1012345678','2024-03-22 09:40:00'],
                    ['C011','Emeka','', 'Nwosu','emeka.nwosu@email.com','+234 818 901 2345','Nigerian','1123456789','Rivers','Port Harcourt','GRA Phase 2, Port Harcourt','NOT VERIFIED','1123456789','2023-10-30 17:15:00'],
                    ['C012','Fatima','', 'Usman','fatima.usman@email.com','+234 819 012 3456','Nigerian','2123456789','FCT','Central Area','Central Area, Abuja','VERIFIED','1223456789','2023-04-16 10:10:00'],
                ];

                $customerIdMap = [];
                $insertCustomer = $pdo->prepare("INSERT INTO customers (customer_id, first_name, middle_name, last_name, email, phone_number, nationality, nin, state_of_origin, lga, residential_address, address_status, account_number, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                foreach ($seedCustomers as $c) {
                    $insertCustomer->execute($c);
                    $customerIdMap[$c[0]] = (int)$pdo->lastInsertId();
                }

                $hasSavingsTable = $pdo->query("SHOW TABLES LIKE 'savings'")->fetchColumn();
                if ($hasSavingsTable) {
                    $seedSavings = [
                        ['C001',125000.00,'2024-03-28 09:00:00'],
                        ['C002',450000.00,'2024-04-05 10:30:00'],
                        ['C003',78500.00,'2024-04-01 15:15:00'],
                        ['C004',320000.00,'2024-04-06 11:20:00'],
                        ['C005',890000.00,'2024-04-03 13:40:00'],
                        ['C006',156000.00,'2024-03-30 16:05:00'],
                        ['C007',245000.00,'2024-04-04 12:00:00'],
                        ['C008',670000.00,'2024-04-02 09:25:00'],
                        ['C009',52000.00,'2024-04-07 08:45:00'],
                        ['C010',385000.00,'2024-03-29 14:10:00'],
                        ['C011',50000.00,'2024-03-28 08:30:00'],
                        ['C012',210000.00,'2024-04-06 17:05:00'],
                    ];
                    $insertSavings = $pdo->prepare("INSERT INTO savings (customer_id, balance, last_transaction_date) VALUES (?, ?, ?)");
                    foreach ($seedSavings as $s) {
                        $insertSavings->execute([$customerIdMap[$s[0]] ?? 0, $s[1], $s[2]]);
                    }
                }

                $hasLoansTable = $pdo->query("SHOW TABLES LIKE 'loans'")->fetchColumn();
                if ($hasLoansTable) {
                    $seedLoans = [
                        ['L001','C001',500000.00,12,10.00,45833.33,550000.00,275000.00,'2024-01-15','OPEN','Low Risk'],
                        ['L002','C002',1000000.00,24,10.00,47916.67,1100000.00,720000.00,'2023-12-10','OPEN','Medium Risk'],
                        ['L003','C003',750000.00,18,10.00,45833.33,825000.00,0.00,'2023-06-20','CLOSED','Low Risk'],
                        ['L004','C004',300000.00,6,10.00,55000.00,330000.00,157500.00,'2024-03-05','OPEN','Medium Risk'],
                        ['L005','C005',2000000.00,36,10.00,61111.11,2200000.00,1650000.00,'2023-11-01','OPEN','High Risk'],
                        ['L006','C006',450000.00,12,10.00,41250.00,495000.00,0.00,'2023-03-15','CLOSED','Low Risk'],
                        ['L007','C007',600000.00,15,10.00,44000.00,660000.00,430000.00,'2024-02-01','OPEN','Medium Risk'],
                        ['L008','C008',850000.00,24,10.00,38958.33,935000.00,0.00,'2022-10-20','CLOSED','Low Risk'],
                        ['L009','C009',1500000.00,30,10.00,55000.00,1650000.00,1100000.00,'2023-09-12','OPEN','High Risk'],
                        ['L010','C010',400000.00,10,10.00,44000.00,440000.00,294000.00,'2024-01-25','OPEN','Medium Risk'],
                    ];

                    $insertLoan = $pdo->prepare("INSERT INTO loans (loan_id, customer_id, amount, tenure, interest_rate, monthly_payment, total_repayment, remaining_balance, disbursed_date, status, risk_level) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    foreach ($seedLoans as $l) {
                        $insertLoan->execute([$l[0], $customerIdMap[$l[1]] ?? 0, $l[2], $l[3], $l[4], $l[5], $l[6], $l[7], $l[8], $l[9], $l[10]]);
                    }
                }

                $hasTransactionsTable = $pdo->query("SHOW TABLES LIKE 'transactions'")->fetchColumn();
                if ($hasTransactionsTable) {
                    $seedTx = [
                        ['SAVINGS_DEPOSIT','C001',25000.00,null,'Deposit','2024-03-28 09:00:00'],
                        ['SAVINGS_WITHDRAWAL','C001',5000.00,null,'Withdrawal','2024-03-28 09:10:00'],
                        ['SAVINGS_DEPOSIT','C002',50000.00,null,'Deposit','2024-04-05 10:30:00'],
                        ['SAVINGS_DEPOSIT','C003',10000.00,null,'Deposit','2024-04-01 15:15:00'],
                        ['LOAN_DISBURSEMENT','C001',500000.00,'L001','Loan Disbursed','2024-01-15 08:00:00'],
                        ['LOAN_DISBURSEMENT','C002',1000000.00,'L002','Loan Disbursed','2023-12-10 08:00:00'],
                        ['LOAN_REPAYMENT','C001',45833.33,'L001','Loan Repayment','2024-02-15 08:00:00'],
                        ['LOAN_REPAYMENT','C001',45833.33,'L001','Loan Repayment','2024-03-15 08:00:00'],
                    ];

                    $insertTx = $pdo->prepare("INSERT INTO transactions (type, customer_id, amount, reference_id, description, created_at) VALUES (?, ?, ?, ?, ?, ?)");
                    foreach ($seedTx as $t) {
                        $insertTx->execute([$t[0], $customerIdMap[$t[1]] ?? 0, $t[2], $t[3], $t[4], $t[5]]);
                    }
                }

                $hasNotificationsTable = $pdo->query("SHOW TABLES LIKE 'notifications'")->fetchColumn();
                if ($hasNotificationsTable) {
                    $seedNotifs = [
                        ['C001','Savings Updated','A deposit of ₦25,000 has been added to your savings account.',0,'2024-03-28 09:00:00'],
                        ['C002','Loan Disbursed','Your loan of ₦1,000,000 has been approved and disbursed.',0,'2023-12-10 08:00:00'],
                        ['C004','Profile Verified','Your residential address has been marked as VERIFIED.',1,'2024-01-12 12:00:00'],
                        ['C010','Loan Repayment Due','Your next loan repayment is due soon. Please ensure timely payment.',0,'2024-04-01 09:00:00'],
                    ];

                    $insertNotif = $pdo->prepare("INSERT INTO notifications (customer_id, title, message, is_read, created_at) VALUES (?, ?, ?, ?, ?)");
                    foreach ($seedNotifs as $n) {
                        $insertNotif->execute([$customerIdMap[$n[0]] ?? 0, $n[1], $n[2], $n[3], $n[4]]);
                    }
                }

                $pdo->commit();
            }
        }
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
    }
} catch (PDOException $e) {
    $config = isset($config) ? $config : database_config();
    $missingParts = [];

    if ($config['host'] === 'localhost') {
        $missingParts[] = 'DB_HOST';
    }
    if ($config['dbname'] === 'vantage_ledger') {
        $missingParts[] = 'DB_NAME';
    }
    if ($config['username'] === 'root') {
        $missingParts[] = 'DB_USER';
    }

    if (!empty($missingParts)) {
        fail_with_database_message(
            'Set the Render database environment variables before deploying. Missing or default values detected for: ' . implode(', ', $missingParts) . '. '
            . 'Use an external MySQL database and provide DB_HOST, DB_PORT, DB_NAME, DB_USER, and DB_PASS.'
        );
    }

    fail_with_database_message('Unable to connect to the configured database. Check the host, port, username, password, and database name.');
}
?>
