<?php
require_once __DIR__ . '/includes/header.php';

// Fetch Loan Details if loan_id is provided
$selected_loan = null;
if (isset($_GET['loan_id'])) {
    $stmt = $pdo->prepare("SELECT l.*, c.full_name, c.mobile FROM loans l JOIN customers c ON l.customer_id = c.id WHERE l.id = ?");
    $stmt->execute([$_GET['loan_id']]);
    $selected_loan = $stmt->fetch();
}

// Handle Repayment
if (isset($_POST['process_payment'])) {
    $loan_id = $_POST['loan_id'];
    $payment_date = $_POST['payment_date'];
    $principal = $_POST['principal_amount'] ?: 0;
    $interest = $_POST['interest_amount'] ?: 0;
    $total_paid = $principal + $interest;
    $payment_type = $_POST['payment_type'];
    $payment_mode = $_POST['payment_mode'];
    $receipt_no = generateCode('RCP', 'repayments', 'receipt_no');
    $remarks = sanitize($_POST['remarks']);

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("INSERT INTO repayments (loan_id, payment_date, principal_amount, interest_amount, total_paid, payment_type, payment_mode, receipt_no, remarks) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$loan_id, $payment_date, $principal, $interest, $total_paid, $payment_type, $payment_mode, $receipt_no, $remarks]);

        // If Full Settlement, close the loan
        if ($payment_type === 'Full Settlement') {
            $pdo->prepare("UPDATE loans SET status = 'Closed' WHERE id = ?")->execute([$loan_id]);
        }

        $pdo->commit();
        $_SESSION['success'] = "Payment recorded successfully! Receipt No: $receipt_no";
        echo "<script>window.location.href='repayments.php';</script>";
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }
}

$repayments = $pdo->query("SELECT r.*, l.loan_no, c.full_name FROM repayments r JOIN loans l ON r.loan_id = l.id JOIN customers c ON l.customer_id = c.id ORDER BY r.id DESC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Repayment Management</h4>
    <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#newPaymentModal">
        <i class="fas fa-hand-holding-usd me-2"></i> New Payment
    </button>
</div>

<?php displayAlert(); ?>

<div class="row g-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle datatable">
                        <thead>
                            <tr>
                                <th>Receipt No</th>
                                <th>Loan No</th>
                                <th>Customer</th>
                                <th>Principal</th>
                                <th>Interest</th>
                                <th>Total Paid</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($repayments as $row): ?>
                                <tr>
                                    <td class="fw-bold text-primary"><?php echo $row['receipt_no']; ?></td>
                                    <td class="fw-bold"><?php echo $row['loan_no']; ?></td>
                                    <td><?php echo $row['full_name']; ?></td>
                                    <td><?php echo formatCurrency($row['principal_amount']); ?></td>
                                    <td><?php echo formatCurrency($row['interest_amount']); ?></td>
                                    <td class="fw-bold text-success"><?php echo formatCurrency($row['total_paid']); ?></td>
                                    <td><span class="badge bg-info text-dark"><?php echo $row['payment_type']; ?></span></td>
                                    <td><?php echo formatDate($row['payment_date']); ?></td>
                                    <td>
                                        <a href="receipts/payment_receipt.php?id=<?php echo $row['id']; ?>" target="_blank" class="btn btn-light btn-sm rounded-circle"><i class="fas fa-print text-primary"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- New Payment Modal -->
<div class="modal fade" id="newPaymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Collect Repayment</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Select Active Loan</label>
                        <select name="loan_id" class="form-select" required>
                            <option value="">-- Select Loan --</option>
                            <?php
                            $active_loans = $pdo->query("SELECT l.id, l.loan_no, c.full_name FROM loans l JOIN customers c ON l.customer_id = c.id WHERE l.status != 'Closed'")->fetchAll();
                            foreach ($active_loans as $al) {
                                $selected = (isset($_GET['loan_id']) && $_GET['loan_id'] == $al['id']) ? 'selected' : '';
                                echo "<option value='{$al['id']}' $selected>{$al['loan_no']} - {$al['full_name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Payment Date</label>
                        <input type="date" name="payment_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Interest Paid</label>
                            <input type="number" name="interest_amount" class="form-control" step="0.01" value="0.00">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Principal Paid</label>
                            <input type="number" name="principal_amount" class="form-control" step="0.01" value="0.00">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Payment Type</label>
                        <select name="payment_type" class="form-select" required>
                            <option value="Interest Only">Interest Only</option>
                            <option value="Part Payment">Part Payment</option>
                            <option value="Full Settlement">Full Settlement</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Payment Mode</label>
                        <select name="payment_mode" class="form-select" required>
                            <option value="Cash">Cash</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                            <option value="UPI">UPI</option>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold">Remarks</label>
                        <textarea name="remarks" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" name="process_payment" class="btn btn-primary w-100 rounded-pill">Confirm Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if (isset($_GET['loan_id'])): ?>
    <script>
        var myModal = new bootstrap.Modal(document.getElementById('newPaymentModal'));
        myModal.show();
    </script>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>