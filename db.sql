CREATE DATABASE IF NOT EXISTS vantage_ledger;
USE vantage_ledger;

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    profile_pic VARCHAR(255) DEFAULT 'default_admin.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id VARCHAR(10) UNIQUE NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    middle_name VARCHAR(50),
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone_number VARCHAR(20) NOT NULL,
    nationality VARCHAR(50) NOT NULL,
    nin VARCHAR(20),
    state_of_origin VARCHAR(50),
    lga VARCHAR(50),
    residential_address TEXT NOT NULL,
    address_status ENUM('VERIFIED', 'NOT VERIFIED') DEFAULT 'NOT VERIFIED',
    account_number VARCHAR(20) UNIQUE,
    id_document VARCHAR(255),
    passport_photo VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_edited TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS loans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    loan_id VARCHAR(10) UNIQUE NOT NULL,
    customer_id INT NOT NULL,
    amount DECIMAL(15, 2) NOT NULL,
    tenure INT NOT NULL,
    interest_rate DECIMAL(5, 2) DEFAULT 10.00,
    monthly_payment DECIMAL(15, 2) NOT NULL,
    total_repayment DECIMAL(15, 2) NOT NULL,
    remaining_balance DECIMAL(15, 2) NOT NULL,
    disbursed_date DATE NOT NULL,
    status ENUM('OPEN', 'CLOSED') DEFAULT 'OPEN',
    risk_level ENUM('Low Risk', 'Medium Risk', 'High Risk') DEFAULT 'Low Risk',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS savings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNIQUE NOT NULL,
    balance DECIMAL(15, 2) DEFAULT 0.00,
    last_transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type ENUM('LOAN_DISBURSEMENT', 'LOAN_REPAYMENT', 'SAVINGS_DEPOSIT', 'SAVINGS_WITHDRAWAL') NOT NULL,
    customer_id INT NOT NULL,
    amount DECIMAL(15, 2) NOT NULL,
    reference_id VARCHAR(50),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    title VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
);

INSERT INTO admins (full_name, email, password)
VALUES ('Timi Pere-Albert', 'admin@vantage.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO customers (id, customer_id, first_name, middle_name, last_name, email, phone_number, nationality, nin, state_of_origin, lga, residential_address, address_status, account_number, id_document, passport_photo, created_at)
VALUES
(1, 'C001', 'Adebayo', NULL, 'Okonkwo', 'adebayo.okonkwo@email.com', '+234 803 456 7890', 'Nigerian', '1234567890', 'Lagos', 'Eti-Osa', 'Lekki Phase 1, Lagos', 'NOT VERIFIED', '0123456789', NULL, NULL, '2023-05-12 10:30:00'),
(2, 'C002', 'Chioma', NULL, 'Nwankwo', 'chioma.nwankwo@email.com', '+234 805 123 4567', 'Nigerian', '2345678901', 'FCT', 'Wuse', 'Wuse 2, Abuja', 'VERIFIED', '0234567890', NULL, NULL, '2023-08-20 15:10:00'),
(3, 'C003', 'Ibrahim', NULL, 'Musa', 'ibrahim.musa@email.com', '+234 807 890 1234', 'Nigerian', '3456789012', 'Kaduna', 'Kaduna North', 'Barnawa, Kaduna', 'NOT VERIFIED', '0345678901', NULL, NULL, '2023-11-15 09:20:00'),
(4, 'C004', 'Ngozi', NULL, 'Eze', 'ngozi.eze@email.com', '+234 810 234 5678', 'Nigerian', '4567890123', 'Enugu', 'Enugu North', 'Independence Layout, Enugu', 'VERIFIED', '0456789012', NULL, NULL, '2024-01-10 11:45:00'),
(5, 'C005', 'Yusuf', NULL, 'Abdullahi', 'yusuf.abdullahi@email.com', '+234 812 345 6789', 'Nigerian', '5678901234', 'Kano', 'Kano Municipal', 'Nasarawa GRA, Kano', 'VERIFIED', '0567890123', NULL, NULL, '2023-07-25 13:00:00'),
(6, 'C006', 'Blessing', NULL, 'Okeke', 'blessing.okeke@email.com', '+234 813 456 7890', 'Nigerian', '6789012345', 'Enugu', 'Enugu South', 'Achara Layout, Enugu', 'NOT VERIFIED', '0678901234', NULL, NULL, '2023-09-03 08:05:00'),
(7, 'C007', 'Mohammed', NULL, 'Ali', 'mohammed.ali@email.com', '+234 814 567 8901', 'Nigerian', '7890123456', 'Kano', 'Gwale', 'Gwale, Kano', 'VERIFIED', '0789012345', NULL, NULL, '2024-02-14 14:30:00'),
(8, 'C008', 'Funke', NULL, 'Adeyemi', 'funke.adeyemi@email.com', '+234 815 678 9012', 'Nigerian', '8901234567', 'Lagos', 'Ikeja', 'Alausa, Ikeja, Lagos', 'VERIFIED', '0890123456', NULL, NULL, '2023-06-18 16:05:00'),
(9, 'C009', 'Chukwudi', NULL, 'Obi', 'chukwudi.obi@email.com', '+234 816 789 0123', 'Nigerian', '9012345678', 'Enugu', 'Enugu East', 'Trans-Ekulu, Enugu', 'NOT VERIFIED', '0901234567', NULL, NULL, '2023-12-08 12:15:00'),
(10, 'C010', 'Aisha', NULL, 'Bello', 'aisha.bello@email.com', '+234 817 890 1234', 'Nigerian', '0123456789', 'FCT', 'Garki', 'Area 3, Garki, Abuja', 'VERIFIED', '1012345678', NULL, NULL, '2024-03-22 09:40:00'),
(11, 'C011', 'Emeka', NULL, 'Nwosu', 'emeka.nwosu@email.com', '+234 818 901 2345', 'Nigerian', '1123456789', 'Rivers', 'Port Harcourt', 'GRA Phase 2, Port Harcourt', 'NOT VERIFIED', '1123456789', NULL, NULL, '2023-10-30 17:15:00'),
(12, 'C012', 'Fatima', NULL, 'Usman', 'fatima.usman@email.com', '+234 819 012 3456', 'Nigerian', '2123456789', 'FCT', 'Central Area', 'Central Area, Abuja', 'VERIFIED', '1223456789', NULL, NULL, '2023-04-16 10:10:00');

INSERT INTO savings (id, customer_id, balance, last_transaction_date)
VALUES
(1, 1, 125000.00, '2024-03-28 09:00:00'),
(2, 2, 450000.00, '2024-04-05 10:30:00'),
(3, 3, 78500.00, '2024-04-01 15:15:00'),
(4, 4, 320000.00, '2024-04-06 11:20:00'),
(5, 5, 890000.00, '2024-04-03 13:40:00'),
(6, 6, 156000.00, '2024-03-30 16:05:00'),
(7, 7, 245000.00, '2024-04-04 12:00:00'),
(8, 8, 670000.00, '2024-04-02 09:25:00'),
(9, 9, 52000.00, '2024-04-07 08:45:00'),
(10, 10, 385000.00, '2024-03-29 14:10:00'),
(11, 11, 50000.00, '2024-03-28 08:30:00'),
(12, 12, 210000.00, '2024-04-06 17:05:00');

INSERT INTO loans (loan_id, customer_id, amount, tenure, monthly_payment, total_repayment, remaining_balance, disbursed_date, status, risk_level)
VALUES
('L001', 1, 500000.00, 12, 45833.33, 550000.00, 275000.00, '2024-01-15', 'OPEN', 'Low Risk'),
('L002', 2, 1000000.00, 24, 47916.67, 1100000.00, 720000.00, '2023-12-10', 'OPEN', 'Medium Risk'),
('L003', 3, 750000.00, 18, 45833.33, 825000.00, 0.00, '2023-06-20', 'CLOSED', 'Low Risk'),
('L004', 4, 300000.00, 6, 55000.00, 330000.00, 157500.00, '2024-03-05', 'OPEN', 'Medium Risk'),
('L005', 5, 2000000.00, 36, 61111.11, 2200000.00, 1650000.00, '2023-11-01', 'OPEN', 'High Risk'),
('L006', 6, 450000.00, 12, 41250.00, 495000.00, 0.00, '2023-03-15', 'CLOSED', 'Low Risk'),
('L007', 7, 600000.00, 15, 44000.00, 660000.00, 430000.00, '2024-02-01', 'OPEN', 'Medium Risk'),
('L008', 8, 850000.00, 24, 38958.33, 935000.00, 0.00, '2022-10-20', 'CLOSED', 'Low Risk'),
('L009', 9, 1500000.00, 30, 55000.00, 1650000.00, 1100000.00, '2023-09-12', 'OPEN', 'High Risk'),
('L010', 10, 400000.00, 10, 44000.00, 440000.00, 294000.00, '2024-01-25', 'OPEN', 'Medium Risk');

INSERT INTO transactions (type, customer_id, amount, reference_id, description, created_at)
VALUES
('SAVINGS_DEPOSIT', 1, 25000.00, NULL, 'Deposit', '2024-03-28 09:00:00'),
('SAVINGS_WITHDRAWAL', 1, 5000.00, NULL, 'Withdrawal', '2024-03-28 09:10:00'),
('SAVINGS_DEPOSIT', 2, 50000.00, NULL, 'Deposit', '2024-04-05 10:30:00'),
('SAVINGS_DEPOSIT', 3, 10000.00, NULL, 'Deposit', '2024-04-01 15:15:00'),
('LOAN_DISBURSEMENT', 1, 500000.00, 'L001', 'Loan Disbursed', '2024-01-15 08:00:00'),
('LOAN_DISBURSEMENT', 2, 1000000.00, 'L002', 'Loan Disbursed', '2023-12-10 08:00:00'),
('LOAN_REPAYMENT', 1, 45833.33, 'L001', 'Loan Repayment', '2024-02-15 08:00:00'),
('LOAN_REPAYMENT', 1, 45833.33, 'L001', 'Loan Repayment', '2024-03-15 08:00:00');

INSERT INTO notifications (customer_id, title, message, is_read, created_at)
VALUES
(1, 'Savings Updated', 'A deposit of ₦25,000 has been added to your savings account.', FALSE, '2024-03-28 09:00:00'),
(2, 'Loan Disbursed', 'Your loan of ₦1,000,000 has been approved and disbursed.', FALSE, '2023-12-10 08:00:00'),
(4, 'Profile Verified', 'Your residential address has been marked as VERIFIED.', TRUE, '2024-01-12 12:00:00'),
(10, 'Loan Repayment Due', 'Your next loan repayment is due soon. Please ensure timely payment.', FALSE, '2024-04-01 09:00:00');
