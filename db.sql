CREATE DATABASE IF NOT EXISTS zircon_ledger;
USE zircon_ledger;

-- Admin Users Table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    profile_pic VARCHAR(255) DEFAULT 'default_admin.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Customers Table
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

-- Loans Table
CREATE TABLE IF NOT EXISTS loans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    loan_id VARCHAR(10) UNIQUE NOT NULL,
    customer_id INT NOT NULL,
    amount DECIMAL(15, 2) NOT NULL,
    tenure INT NOT NULL, -- in months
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

-- Savings Table
CREATE TABLE IF NOT EXISTS savings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNIQUE NOT NULL,
    balance DECIMAL(15, 2) DEFAULT 0.00,
    last_transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
);

-- Transactions History Table (Loans and Savings)
CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type ENUM('LOAN_DISBURSEMENT', 'LOAN_REPAYMENT', 'SAVINGS_DEPOSIT', 'SAVINGS_WITHDRAWAL') NOT NULL,
    customer_id INT NOT NULL,
    amount DECIMAL(15, 2) NOT NULL,
    reference_id VARCHAR(50), -- Loan ID or Transaction Ref
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
);

-- Notifications Table
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    title VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
);

-- Insert a default admin (password: password123)
INSERT INTO admins (full_name, email, password) 
VALUES ('Timi Pere-Albert', 'admin@zircon.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert 20 Test Customers
INSERT INTO customers (customer_id, first_name, middle_name, last_name, email, phone_number, nationality, nin, state_of_origin, lga, residential_address, address_status, account_number, created_at) VALUES
('C001', 'Adebayo', 'Oluwaseun', 'Okonkwo', 'adebayo.okonkwo@email.com', '+234 803 456 7890', 'Nigerian', '12345678901', 'Lagos', 'Eti-Osa', '15 Admiralty Way, Lekki Phase 1', 'NOT VERIFIED', '0123456789', '2023-05-12'),
('C002', 'Chioma', 'Grace', 'Nwankwo', 'chioma.nwankwo@email.com', '+234 805 123 4567', 'Nigerian', '23456789012', 'FCT', 'Wuse', 'Block G, Wuse II District', 'VERIFIED', '0234567890', '2023-08-20'),
('C003', 'Ibrahim', 'Sani', 'Musa', 'ibrahim.musa@email.com', '+234 807 890 1234', 'Nigerian', '34567890123', 'Kaduna', 'Kaduna North', 'No 45 Independence Way', 'NOT VERIFIED', '0345678901', '2023-11-15'),
('C004', 'Ngozi', 'Ifeoma', 'Eze', 'ngozi.eze@email.com', '+234 810 234 5678', 'Nigerian', '45678901234', 'Enugu', 'Enugu North', '22 Zik Avenue', 'VERIFIED', '0456789012', '2024-01-10'),
('C005', 'Yusuf', 'Bello', 'Abdullahi', 'yusuf.abdullahi@email.com', '+234 812 345 6789', 'Nigerian', '56789012345', 'Kano', 'Kano Municipal', 'Airport Road, Kano City', 'VERIFIED', '0567890123', '2023-07-25'),
('C006', 'Blessing', 'Ugochi', 'Okeke', 'blessing.okeke@email.com', '+234 813 456 7890', 'Nigerian', '67890123456', 'Enugu', 'Enugu South', '10 Agbani Road', 'NOT VERIFIED', '0678901234', '2023-09-03'),
('C007', 'Mohammed', 'Idris', 'Ali', 'mohammed.ali@email.com', '+234 814 567 8901', 'Nigerian', '78901234567', 'Kano', 'Gwale', 'Zoo Road, Kano', 'VERIFIED', '0789012345', '2024-02-14'),
('C008', 'Funke', 'Abosede', 'Adeyemi', 'funke.adeyemi@email.com', '+234 815 678 9012', 'Nigerian', '89012345678', 'Lagos', 'Ikeja', 'Allen Avenue, Ikeja', 'VERIFIED', '0890123456', '2022-10-20'),
('C009', 'Chukwudi', 'Emeka', 'Obi', 'chukwudi.obi@email.com', '+234 816 789 0123', 'Nigerian', '90123456789', 'Enugu', 'Enugu East', 'Trans-Ekulu Estate', 'NOT VERIFIED', '0901234567', '2023-12-08'),
('C010', 'Aisha', 'Fatima', 'Bello', 'aisha.bello@email.com', '+234 817 890 1234', 'Nigerian', '01234567890', 'FCT', 'Garki', 'Garki Area 1', 'VERIFIED', '1012345678', '2024-03-22'),
('C011', 'Emeka', 'John', 'Nwosu', 'emeka.nwosu@email.com', '+234 818 901 2345', 'Nigerian', '11223344556', 'Rivers', 'Port Harcourt', '25 Aba Road', 'NOT VERIFIED', '1122334455', '2023-10-30'),
('C012', 'Fatima', 'Zainab', 'Usman', 'fatima.usman@email.com', '+234 819 012 3456', 'Nigerian', '22334455667', 'FCT', 'Central Area', 'CBD Towers', 'VERIFIED', '2233445566', '2023-04-16'),
('C013', 'Olumide', 'Segun', 'Bakare', 'olumide.bakare@email.com', '+234 820 123 4567', 'Nigerian', '33445566778', 'Lagos', 'Ojo', 'Lagos-Badagry Expressway', 'NOT VERIFIED', '3344556677', '2023-06-05'),
('C014', 'Zainab', 'Hajiya', 'Lawal', 'zainab.lawal@email.com', '+234 821 234 5678', 'Nigerian', '44556677889', 'Katsina', 'Katsina City', 'Katsina Road', 'VERIFIED', '4455667788', '2024-01-25'),
('C015', 'Tunde', 'Babatunde', 'Folawiyo', 'tunde.folawiyo@email.com', '+234 822 345 6789', 'Nigerian', '55667788990', 'Lagos', 'Badagry', 'Wharf Road', 'VERIFIED', '5566778899', '2023-02-12'),
('C016', 'Amaka', 'Kelechi', 'Igwe', 'amaka.igwe@email.com', '+234 823 456 7890', 'Nigerian', '66778899001', 'Anambra', 'Onitsha', 'New Market Road', 'NOT VERIFIED', '6677889900', '2023-11-28'),
('C017', 'Abubakar', 'Umar', 'Sadiq', 'abubakar.sadiq@email.com', '+234 824 567 8901', 'Nigerian', '77889900112', 'Sokoto', 'Sokoto North', 'Sultan Palace Road', 'VERIFIED', '7788990011', '2023-09-15'),
('C018', 'Ifeanyi', 'Chidi', 'Ejiofor', 'ifeanyi.ejiofor@email.com', '+234 825 678 9012', 'Nigerian', '88990011223', 'Imo', 'Owerri Municipal', 'Douglas Road', 'NOT VERIFIED', '8899001122', '2024-04-01'),
('C019', 'Kemi', 'Opeyemi', 'Akindele', 'kemi.akindele@email.com', '+234 826 789 0123', 'Nigerian', '99001122334', 'Ogun', 'Abeokuta North', 'Lalubu Road', 'VERIFIED', '9900112233', '2023-03-10'),
('C020', 'Musa', 'Danjuma', 'Haruna', 'musa.haruna@email.com', '+234 827 890 1234', 'Nigerian', '00112233445', 'Borno', 'Maiduguri Municipal', 'Baga Road', 'NOT VERIFIED', '0011223344', '2023-12-22');

-- Insert Initial Savings for all 20 Customers
INSERT INTO savings (customer_id, balance) VALUES
(1, 125000.00), (2, 450000.00), (3, 78500.00), (4, 320000.00), (5, 890000.00),
(6, 156000.00), (7, 245000.00), (8, 670000.00), (9, 52000.00), (10, 385000.00),
(11, 210000.00), (12, 540000.00), (13, 95000.00), (14, 430000.00), (15, 620000.00),
(16, 180000.00), (17, 310000.00), (18, 45000.00), (19, 560000.00), (20, 290000.00);

-- Insert Sample Loans
INSERT INTO loans (loan_id, customer_id, amount, tenure, monthly_payment, total_repayment, remaining_balance, disbursed_date, status, risk_level) VALUES
('L001', 1, 500000.00, 12, 45833.33, 550000.00, 275000.00, '2024-01-15', 'OPEN', 'Low Risk'),
('L002', 2, 1000000.00, 24, 47916.67, 1150000.00, 720000.00, '2023-12-10', 'OPEN', 'Low Risk'),
('L003', 3, 750000.00, 18, 45833.33, 825000.00, 0.00, '2023-06-20', 'CLOSED', 'Medium Risk'),
('L004', 4, 300000.00, 6, 52500.00, 315000.00, 157500.00, '2024-03-05', 'OPEN', 'Low Risk'),
('L005', 5, 2000000.00, 36, 61111.11, 2200000.00, 1650000.00, '2023-11-01', 'OPEN', 'Medium Risk'),
('L006', 6, 450000.00, 12, 41250.00, 495000.00, 0.00, '2023-03-15', 'CLOSED', 'High Risk'),
('L007', 7, 600000.00, 15, 43000.00, 645000.00, 430000.00, '2024-02-01', 'OPEN', 'Low Risk'),
('L008', 8, 850000.00, 24, 40625.00, 975000.00, 0.00, '2022-10-20', 'CLOSED', 'Low Risk'),
('L009', 9, 1500000.00, 30, 55000.00, 1650000.00, 1100000.00, '2023-09-12', 'OPEN', 'High Risk'),
('L010', 10, 400000.00, 10, 42000.00, 420000.00, 294000.00, '2024-01-25', 'OPEN', 'Low Risk');

-- Insert Sample Transactions
INSERT INTO transactions (type, customer_id, amount, reference_id, description, created_at) VALUES
('SAVINGS_DEPOSIT', 1, 125000.00, 'T101', 'Initial Deposit', '2023-05-12 10:00:00'),
('LOAN_DISBURSEMENT', 1, 500000.00, 'L001', 'Loan Disbursed', '2024-01-15 09:00:00'),
('LOAN_REPAYMENT', 1, 45833.33, 'L001', 'Monthly Repayment', '2024-02-15 11:00:00'),
('SAVINGS_DEPOSIT', 2, 450000.00, 'T102', 'Initial Deposit', '2023-08-20 14:30:00'),
('LOAN_DISBURSEMENT', 2, 1000000.00, 'L002', 'Loan Disbursed', '2023-12-10 10:00:00'),
('SAVINGS_WITHDRAWAL', 5, 50000.00, 'T103', 'Cash Withdrawal', '2024-04-05 16:00:00'),
('SAVINGS_DEPOSIT', 10, 100000.00, 'T104', 'Mobile Transfer', '2024-03-29 12:00:00');
