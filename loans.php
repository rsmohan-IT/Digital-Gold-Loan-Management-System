<?php
require_once __DIR__ . '/includes/header.php';

// Fetch Gold Rate
$current_gold_rate = getGoldRate();
$default_interest = getSettings()['default_interest_percent'];
$default_fee = getSettings()['default_processing_fee'];

// Handle Loan Creation
if (isset($_POST['create_loan'])) {
    $customer_id = $_POST['customer_id'];
    $loan_no = generateCode('LN', 'loans', 'loan_no');
    $loan_date = $_POST['loan_date'];
    $gold_rate = $_POST['gold_rate'];
    $gross_weight = $_POST['gross_weight'];
    $stone_weight = $_POST['stone_weight'];
    $net_weight = $_POST['net_weight'];
    $eligible_amount = $_POST['eligible_amount'];
    $loan_amount = $_POST['loan_amount'];
    $interest_percent = $_POST['interest_percent'];
    $processing_fee = $_POST['processing_fee'];
    $disbursement_amount = $loan_amount - $processing_fee;
    $loan_period = $_POST['loan_period'];
    $payment_mode = $_POST['payment_mode'];

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("INSERT INTO loans (loan_no, customer_id, loan_date, gold_rate_at_loan, gross_weight, stone_weight, net_weight, eligible_amount, loan_amount, interest_percent, processing_fee, disbursement_amount, loan_period_months, payment_mode) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$loan_no, $customer_id, $loan_date, $gold_rate, $gross_weight, $stone_weight, $net_weight, $eligible_amount, $loan_amount, $interest_percent, $processing_fee, $disbursement_amount, $loan_period, $payment_mode]);
        $loan_id = $pdo->lastInsertId();

        // Insert Items
        if (isset($_POST['item_name'])) {
            $stmt_item = $pdo->prepare("INSERT INTO loan_items (loan_id, item_name, quantity, weight) VALUES (?, ?, ?, ?)");
            for ($i = 0; $i < count($_POST['item_name']); $i++) {
                if (!empty($_POST['item_name'][$i])) {
                    $stmt_item->execute([$loan_id, $_POST['item_name'][$i], $_POST['item_qty'][$i], $_POST['item_weight'][$i]]);
                }
            }
        }

        $pdo->commit();
        $_SESSION['success'] = "Loan created successfully! Loan No: $loan_no";
        echo "<script>window.location.href='loans.php';</script>";
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }
}

$loans = $pdo->query("SELECT l.*, c.full_name, c.mobile FROM loans l JOIN customers c ON l.customer_id = c.id ORDER BY l.id DESC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Gold Loan Management</h4>
    <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#newLoanModal">
        <i class="fas fa-plus-circle me-2"></i> New Gold Loan
    </button>
</div>

<?php displayAlert(); ?>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle datatable">
                <thead>
                    <tr>
                        <th>Loan No</th>
                        <th>Customer</th>
                        <th>Net Wt.</th>
                        <th>Loan Amt</th>
                        <th>Interest %</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($loans as $row): ?>
                        <tr>
                            <td class="fw-bold text-primary"><?php echo $row['loan_no']; ?></td>
                            <td>
                                <div><?php echo $row['full_name']; ?></div>
                                <small class="text-muted"><?php echo $row['mobile']; ?></small>
                            </td>
                            <td><?php echo $row['net_weight']; ?> g</td>
                            <td class="fw-bold"><?php echo formatCurrency($row['loan_amount']); ?></td>
                            <td><?php echo $row['interest_percent']; ?> %</td>
                            <td>
                                <span class="badge rounded-pill <?php echo $row['status'] == 'Active' ? 'bg-success' : ($row['status'] == 'Closed' ? 'bg-secondary' : 'bg-danger'); ?>">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                            <td><?php echo formatDate($row['loan_date']); ?></td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm rounded-circle" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu shadow">
                                        <li><a class="dropdown-item" href="receipts/loan_agreement.php?id=<?php echo $row['id']; ?>" target="_blank"><i class="fas fa-print me-2"></i> Print Agreement</a></li>
                                        <li><a class="dropdown-item" href="repayments.php?loan_id=<?php echo $row['id']; ?>"><i class="fas fa-hand-holding-usd me-2"></i> Collect Payment</a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item text-danger" href="#"><i class="fas fa-trash me-2"></i> Close Loan</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- New Loan Modal -->
<div class="modal fade" id="newLoanModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Create New Gold Loan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <!-- Customer Selection -->
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Search Customer</label>
                            <input type="text" id="customer_search" class="form-control" onkeyup="searchCustomer(this.value)" placeholder="Name or Mobile..." required autocomplete="off">
                            <input type="hidden" name="customer_id" id="customer_id" required>
                            <div id="customer_results" class="list-group position-absolute w-auto shadow-sm z-3"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Loan Date</label>
                            <input type="date" name="loan_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Current Gold Rate (per g)</label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" name="gold_rate" id="gold_rate" class="form-control bg-light" value="<?php echo $current_gold_rate; ?>" step="0.01">
                            </div>
                        </div>

                        <!-- Gold Weights -->
                        <div class="col-12">
                            <hr>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Gross Weight (g)</label>
                            <input type="number" name="gross_weight" id="gross_weight" class="form-control" step="0.001" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Stone Weight (g)</label>
                            <input type="number" name="stone_weight" id="stone_weight" class="form-control" step="0.001" value="0.000">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Net Gold Weight (g)</label>
                            <input type="number" name="net_weight" id="net_weight" class="form-control bg-light fw-bold text-primary" step="0.001" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Max Eligible Amt</label>
                            <input type="number" name="eligible_amount" id="eligible_amount" class="form-control bg-light fw-bold text-success" readonly>
                        </div>

                        <!-- Items Detail -->
                        <div class="col-12 mt-4">
                            <h6 class="fw-bold mb-3"><i class="fas fa-list me-2"></i> Pledged Items</h6>
                            <div id="item_rows">
                                <div class="row g-2 mb-2">
                                    <div class="col-md-6">
                                        <input type="text" name="item_name[]" class="form-control" placeholder="Item (e.g. Ring, Chain)">
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" name="item_qty[]" class="form-control" placeholder="Qty" value="1">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="number" name="item_weight[]" class="form-control" placeholder="Weight (g)" step="0.001">
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addItemRow()"><i class="fas fa-plus me-1"></i> Add Item</button>
                        </div>

                        <!-- Loan Terms -->
                        <div class="col-12">
                            <hr>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Loan Amount</label>
                            <input type="number" name="loan_amount" id="loan_amount" class="form-control fw-bold border-primary" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Interest % (Monthly)</label>
                            <input type="number" name="interest_percent" class="form-control" step="0.01" value="<?php echo $default_interest; ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold">Processing Fee</label>
                            <input type="number" name="processing_fee" class="form-control" value="<?php echo $default_fee; ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold">Period (Months)</label>
                            <select name="loan_period" class="form-select">
                                <option value="3">3 Months</option>
                                <option value="6">6 Months</option>
                                <option value="12" selected>12 Months</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold">Pay Mode</label>
                            <select name="payment_mode" class="form-select">
                                <option value="Cash">Cash</option>
                                <option value="Bank Transfer">Bank</option>
                                <option value="UPI">UPI</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="create_loan" class="btn btn-primary rounded-pill px-5">Sanction Loan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function addItemRow() {
        const container = document.getElementById('item_rows');
        const row = document.createElement('div');
        row.className = 'row g-2 mb-2';
        row.innerHTML = `
        <div class="col-md-6"><input type="text" name="item_name[]" class="form-control" placeholder="Item"></div>
        <div class="col-md-2"><input type="number" name="item_qty[]" class="form-control" placeholder="Qty" value="1"></div>
        <div class="col-md-4"><input type="number" name="item_weight[]" class="form-control" placeholder="Weight (g)" step="0.001"></div>
    `;
        container.appendChild(row);
    }
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>