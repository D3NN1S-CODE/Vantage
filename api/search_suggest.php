<?php
require_once '../config/db.php';
header('Content-Type: application/json');

$q = $_GET['q'] ?? '';
$type = $_GET['type'] ?? 'customers';

if (strlen($q) < 2) {
    echo json_encode([]);
    exit;
}

$results = [];

if ($type == 'customers') {
    $stmt = $pdo->prepare("SELECT id, first_name, last_name, customer_id, account_number FROM customers 
                          WHERE first_name LIKE ? OR last_name LIKE ? OR customer_id LIKE ? OR account_number LIKE ? 
                          LIMIT 5");
    $stmt->execute(["%$q%", "%$q%", "%$q%", "%$q%"]);
    while ($row = $stmt->fetch()) {
        $results[] = [
            'id' => (int)$row['id'],
            'title' => $row['first_name'] . ' ' . $row['last_name'],
            'subtitle' => 'ID: ' . $row['customer_id'] . ' | Acc: ' . $row['account_number'],
            'value' => $row['first_name'] . ' ' . $row['last_name']
        ];
    }
} elseif ($type == 'loans') {
    $stmt = $pdo->prepare("SELECT l.loan_id, c.first_name, c.last_name FROM loans l 
                          JOIN customers c ON l.customer_id = c.id
                          WHERE l.loan_id LIKE ? OR c.first_name LIKE ? OR c.last_name LIKE ? 
                          LIMIT 5");
    $stmt->execute(["%$q%", "%$q%", "%$q%"]);
    while ($row = $stmt->fetch()) {
        $results[] = [
            'title' => $row['loan_id'],
            'subtitle' => 'Customer: ' . $row['first_name'] . ' ' . $row['last_name'],
            'value' => $row['loan_id']
        ];
    }
} elseif ($type == 'savings') {
    $stmt = $pdo->prepare("SELECT s.id as savings_id, c.first_name, c.last_name, c.account_number FROM savings s 
                          JOIN customers c ON s.customer_id = c.id
                          WHERE c.first_name LIKE ? OR c.last_name LIKE ? OR c.account_number LIKE ? 
                          LIMIT 5");
    $stmt->execute(["%$q%", "%$q%", "%$q%"]);
    while ($row = $stmt->fetch()) {
        $results[] = [
            'title' => $row['first_name'] . ' ' . $row['last_name'],
            'subtitle' => 'Acc: ' . $row['account_number'],
            'value' => $row['first_name'] . ' ' . $row['last_name'],
            'url' => 'savings_update.php?id=' . $row['savings_id']
        ];
    }
}

echo json_encode($results);
