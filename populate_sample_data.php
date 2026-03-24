<?php
require_once __DIR__ . '/config/db.php';

// Check if running from CLI or if authorized (optional, adding a simple check)
// if (php_sapi_name() !== 'cli') { die("This script must be run from command line."); }

try {
    // 1. Clear existing data (Optional, but good for a fresh start)
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
    $pdo->exec("TRUNCATE TABLE loan_items");
    $pdo->exec("TRUNCATE TABLE repayments");
    $pdo->exec("TRUNCATE TABLE loans");
    $pdo->exec("TRUNCATE TABLE customers");
    $pdo->exec("TRUNCATE TABLE gold_rates");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

    $pdo->beginTransaction();

    // 2. Insert Gold Rates
    $pdo->exec("INSERT INTO gold_rates (rate_per_gram) VALUES (6200.00), (6350.50), (6500.00)");
    $current_rate = 6500.00;

    // 3. Insert Customers
    $customers = [
        ['CUST202602190001', 'John Doe', '9876543210', '1234 5678 9012', '123 Main St, New York', 'Business', ''],
        ['CUST202602190002', 'Jane Smith', '9887766554', '2345 6789 0123', '456 Oak Ave, Los Angeles', 'Salaried', ''],
        ['CUST202602190003', 'Robert Wilson', '9776655443', '3456 7890 1234', '789 Pine Rd, Chicago', 'Self Employed', ''],
        ['CUST202602190004', 'Emily Davis', '9665544332', '4567 8901 2345', '321 Elm St, Houston', 'Doctor', ''],
        ['CUST202602190005', 'Michael Brown', '9554433221', '5678 9012 3456', '654 Maple Dr, Phoenix', 'Engineer', '']
    ];

    $stmt_cust = $pdo->prepare("INSERT INTO customers (customer_code, full_name, mobile, aadhaar_no, address, occupation, photo) VALUES (?, ?, ?, ?, ?, ?, ?)");
    foreach ($customers as $c) {
        $stmt_cust->execute($c);
    }
    $customer_ids = $pdo->query("SELECT id FROM customers")->fetchAll(PDO::FETCH_COLUMN);

    // 4. Insert Loans
    $loans = [
        ['LN202602190001', $customer_ids[0], date('Y-m-d', strtotime('-2 days')), $current_rate, 25.500, 1.500, 24.000, 117000.00, 100000.00, 2.00, 500.00, 99500.00, 'Active', 12, 'Cash'],
        ['LN202602190002', $customer_ids[1], date('Y-m-d', strtotime('-1 month')), $current_rate, 50.000, 2.000, 48.000, 234000.00, 200000.00, 1.50, 1000.00, 199000.00, 'Active', 12, 'Bank Transfer'],
        ['LN202602190003', $customer_ids[2], date('Y-m-d', strtotime('-2 months')), $current_rate, 10.000, 0.500, 9.500, 46312.50, 40000.00, 2.50, 200.00, 39800.00, 'Closed', 6, 'UPI'],
        ['LN202602190004', $customer_ids[3], date('Y-m-d', strtotime('-5 days')), $current_rate, 100.000, 4.000, 96.000, 468000.00, 400000.00, 1.80, 2000.00, 398000.00, 'Active', 12, 'Bank Transfer'],
        ['LN202602190005', $customer_ids[4], date('Y-m-d', strtotime('-15 days')), $current_rate, 15.000, 0.000, 15.000, 73125.00, 60000.00, 2.00, 300.00, 59700.00, 'Active', 12, 'Cash']
    ];

    $stmt_loan = $pdo->prepare("INSERT INTO loans (loan_no, customer_id, loan_date, gold_rate_at_loan, gross_weight, stone_weight, net_weight, eligible_amount, loan_amount, interest_percent, processing_fee, disbursement_amount, status, loan_period_months, payment_mode) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($loans as $l) {
        $stmt_loan->execute($l);
    }
    $loan_ids = $pdo->query("SELECT id FROM loans")->fetchAll(PDO::FETCH_COLUMN);

    // 5. Insert Loan Items
    $items = [
        [$loan_ids[0], 'Gold Chain', 1, 15.500],
        [$loan_ids[0], 'Gold Ring', 1, 10.000],
        [$loan_ids[1], 'Gold Bangles', 2, 50.000],
        [$loan_ids[2], 'Gold Earring', 1, 10.000],
        [$loan_ids[3], 'Gold Neckless', 1, 60.000],
        [$loan_ids[3], 'Gold Bracelets', 2, 40.000],
        [$loan_ids[4], 'Gold Ring', 2, 15.000]
    ];

    $stmt_item = $pdo->prepare("INSERT INTO loan_items (loan_id, item_name, quantity, weight) VALUES (?, ?, ?, ?)");
    foreach ($items as $it) {
        $stmt_item->execute($it);
    }

    // 6. Insert Repayments
    $repayments = [
        [$loan_ids[1], date('Y-m-d', strtotime('-15 days')), 0.00, 3000.00, 3000.00, 'Interest Only', 'UPI', 'RCP202602190001', 'First month interest paid'],
        [$loan_ids[2], date('Y-m-d', strtotime('-1 month')), 20000.00, 1000.00, 21000.00, 'Part Payment', 'Cash', 'RCP202602190002', 'Half principal paid'],
        [$loan_ids[2], date('Y-m-d', strtotime('-5 days')), 20000.00, 500.00, 20500.00, 'Full Settlement', 'Bank Transfer', 'RCP202602190003', 'Account closed']
    ];

    $stmt_pay = $pdo->prepare("INSERT INTO repayments (loan_id, payment_date, principal_amount, interest_amount, total_paid, payment_type, payment_mode, receipt_no, remarks) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($repayments as $p) {
        $stmt_pay->execute($p);
    }

    $pdo->commit();
    echo "Sample data populated successfully!\n";
    echo "Summary:\n";
    echo "- 5 Customers added\n";
    echo "- 5 Loans created (4 Active, 1 Closed)\n";
    echo "- 7 Loan items added\n";
    echo "- 3 Payments recorded\n";
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo "Error populating data: " . $e->getMessage() . "\n";
}
