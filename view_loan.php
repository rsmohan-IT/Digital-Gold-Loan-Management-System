<?php
require_once __DIR__ . '/includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: loans.php");
    exit();
}

$stmt = $pdo->prepare("SELECT l.*, c.full_name, c.mobile, c.aadhaar_no, c.address FROM loans l JOIN customers c ON l.customer_id = c.id WHERE l.id = ?");
$stmt->execute([$_GET['id']]);
$loan = $stmt->fetch();

if (!$loan) die("Loan not found");

// Get Items
$stmt_items = $pdo->prepare("SELECT * FROM loan_items WHERE loan_id = ?");
$stmt_items->execute([$loan['id']]);
$items = $stmt_items->fetchAll();

// Get Payments
$stmt_pays = $pdo->prepare("SELECT * FROM repayments WHERE loan_id = ? ORDER BY payment_date DESC");
$stmt_pays->execute([$loan['id']]);
$payments = $stmt_pays->fetchAll();

$total_paid_principal = array_sum(array_column($payments, 'principal_amount'));
$balance_principal = $loan['loan_amount'] - $total_paid_principal;
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Loan Details: <?php echo $loan['loan_no']; ?></h4>
    <div>
        <a href="receipts/loan_agreement.php?id=<?php echo $loan['id']; ?>" target="_blank" class="btn btn-outline-primary rounded-pill px-4"><i class="fas fa-print me-2"></i> Agreement</a>
        <a href="repayments.php?loan_id=<?php echo $loan['id']; ?>" class="btn btn-success rounded-pill px-4 ms-2"><i class="fas fa-hand-holding-usd me-2"></i> Collect Payment</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
            <h5 class="fw-bold mb-3">Customer Info</h5>
            <div class="d-flex align-items-center mb-3">
                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($loan['full_name']); ?>" class="rounded-circle me-3" width="60">
                <div>
                    <h6 class="mb-0 fw-bold"><?php echo $loan['full_name']; ?></h6>
                    <small class="text-muted"><?php echo $loan['mobile']; ?></small>
                </div>
            </div>
            <p class="mb-1"><strong>Aadhaar:</strong> <?php echo $loan['aadhaar_no']; ?></p>
            <p class="mb-0"><strong>Address:</strong><br><small><?php echo $loan['address']; ?></small></p>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-3">Loan Summary</h5>
            <div class="d-flex justify-content-between mb-2">
                <span>Sanctioned Amt:</span>
                <span class="fw-bold"><?php echo formatCurrency($loan['loan_amount']); ?></span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span>Interest Rate:</span>
                <span class="fw-bold"><?php echo $loan['interest_percent']; ?>%/mo</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span>Principal Paid:</span>
                <span class="text-success fw-bold"><?php echo formatCurrency($total_paid_principal); ?></span>
            </div>
            <hr>
            <div class="d-flex justify-content-between">
                <span class="fw-bold text-muted">Current Balance:</span>
                <h4 class="fw-bold text-danger mb-0"><?php echo formatCurrency($balance_principal); ?></h4>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
            <h5 class="fw-bold mb-3">Pledged Ornaments</h5>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Item Name</th>
                            <th>Qty</th>
                            <th>Weight (g)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td><?php echo $item['item_name']; ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td><?php echo $item['weight']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="table-light fw-bold">
                            <td colspan="2">NET GOLD WEIGHT</td>
                            <td><?php echo $loan['net_weight']; ?> g</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-3">Repayment History</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Receipt</th>
                            <th>Interest</th>
                            <th>Principal</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($payments as $pay): ?>
                            <tr>
                                <td><?php echo formatDate($pay['payment_date']); ?></td>
                                <td><a href="receipts/payment_receipt.php?id=<?php echo $pay['id']; ?>" target="_blank"><?php echo $pay['receipt_no']; ?></a></td>
                                <td><?php echo formatCurrency($pay['interest_amount']); ?></td>
                                <td><?php echo formatCurrency($pay['principal_amount']); ?></td>
                                <td class="fw-bold"><?php echo formatCurrency($pay['total_paid']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($payments)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-3">No payments recorded yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>