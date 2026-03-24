<?php
require_once __DIR__ . '/includes/header.php';

$report_type = $_GET['type'] ?? 'collection';
$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-d');

$results = [];

if ($report_type == 'collection') {
    $stmt = $pdo->prepare("SELECT r.*, l.loan_no, c.full_name FROM repayments r JOIN loans l ON r.loan_id = l.id JOIN customers c ON l.customer_id = c.id WHERE r.payment_date BETWEEN ? AND ? ORDER BY r.payment_date DESC");
    $stmt->execute([$start_date, $end_date]);
} elseif ($report_type == 'disbursement') {
    $stmt = $pdo->prepare("SELECT l.*, c.full_name FROM loans l JOIN customers c ON l.customer_id = c.id WHERE l.loan_date BETWEEN ? AND ? ORDER BY l.loan_date DESC");
    $stmt->execute([$start_date, $end_date]);
} elseif ($report_type == 'outstanding') {
    $stmt = $pdo->prepare("SELECT l.*, c.full_name, (l.loan_amount - (SELECT IFNULL(SUM(principal_amount), 0) FROM repayments WHERE loan_id = l.id)) as pending_principal FROM loans l JOIN customers c ON l.customer_id = c.id WHERE l.status = 'Active' ORDER BY l.loan_date ASC");
    $stmt->execute();
}
$results = $stmt->fetchAll();
?>

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <h4 class="fw-bold mb-4">Financial Reports</h4>
        <form class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Report Type</label>
                <select name="type" class="form-select">
                    <option value="collection" <?php echo $report_type == 'collection' ? 'selected' : ''; ?>>Daily Collection</option>
                    <option value="disbursement" <?php echo $report_type == 'disbursement' ? 'selected' : ''; ?>>Loan Disbursement</option>
                    <option value="outstanding" <?php echo $report_type == 'outstanding' ? 'selected' : ''; ?>>Outstanding (All Active)</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" class="form-control" value="<?php echo $start_date; ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" class="form-control" value="<?php echo $end_date; ?>">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100 rounded-pill"><i class="fas fa-search me-2"></i> Generate Report</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">Report Results</h5>
            <button class="btn btn-outline-secondary btn-sm" onclick="window.print()"><i class="fas fa-print me-2"></i> Print Report</button>
        </div>

        <div class="table-responsive">
            <?php if ($report_type == 'collection'): ?>
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Receipt</th>
                            <th>Loan No</th>
                            <th>Customer</th>
                            <th>Amount Paid</th>
                            <th>Mode</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $r): ?>
                            <tr>
                                <td><?php echo formatDate($r['payment_date']); ?></td>
                                <td><?php echo $r['receipt_no']; ?></td>
                                <td><?php echo $r['loan_no']; ?></td>
                                <td><?php echo $r['full_name']; ?></td>
                                <td class="fw-bold text-success"><?php echo formatCurrency($r['total_paid']); ?></td>
                                <td><?php echo $r['payment_mode']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php elseif ($report_type == 'disbursement'): ?>
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Loan No</th>
                            <th>Customer</th>
                            <th>Gold Weight</th>
                            <th>Loan Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $r): ?>
                            <tr>
                                <td><?php echo formatDate($r['loan_date']); ?></td>
                                <td><?php echo $r['loan_no']; ?></td>
                                <td><?php echo $r['full_name']; ?></td>
                                <td><?php echo $r['net_weight']; ?>g</td>
                                <td class="fw-bold"><?php echo formatCurrency($r['loan_amount']); ?></td>
                                <td><span class="badge bg-success"><?php echo $r['status']; ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php elseif ($report_type == 'outstanding'): ?>
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>Loan No</th>
                            <th>Customer</th>
                            <th>Sanc. Date</th>
                            <th>Sanc. Amount</th>
                            <th>Pend. Principal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $r): ?>
                            <tr>
                                <td><?php echo $r['loan_no']; ?></td>
                                <td><?php echo $r['full_name']; ?></td>
                                <td><?php echo formatDate($r['loan_date']); ?></td>
                                <td><?php echo formatCurrency($r['loan_amount']); ?></td>
                                <td class="fw-bold text-danger"><?php echo formatCurrency($r['pending_principal']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>