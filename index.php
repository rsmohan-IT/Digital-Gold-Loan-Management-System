<?php
require_once __DIR__ . '/includes/header.php';

// Fetch Dashboard Stats
$total_active_loans = $pdo->query("SELECT COUNT(*) FROM loans WHERE status = 'Active'")->fetchColumn();
$total_closed_loans = $pdo->query("SELECT COUNT(*) FROM loans WHERE status = 'Closed'")->fetchColumn();
$total_loan_amount = $pdo->query("SELECT SUM(loan_amount) FROM loans WHERE status = 'Active'")->fetchColumn() ?: 0;
$today_collection = $pdo->query("SELECT SUM(total_paid) FROM repayments WHERE payment_date = CURDATE()")->fetchColumn() ?: 0;
$overdue_loans = $pdo->query("SELECT COUNT(*) FROM loans WHERE status = 'Overdue'")->fetchColumn();

// Recent Loans
$recent_loans = $pdo->query("SELECT l.*, c.full_name FROM loans l JOIN customers c ON l.customer_id = c.id ORDER BY l.id DESC LIMIT 5")->fetchAll();
?>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card bg-gold">
            <div class="icon"><i class="fas fa-coins"></i></div>
            <small>Active Loans</small>
            <h2 class="fw-bold mb-0"><?php echo $total_active_loans; ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-deepblue">
            <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
            <small>Total Loan Portfolio</small>
            <h2 class="fw-bold mb-0"><?php echo formatCurrency($total_loan_amount); ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-grad-green">
            <div class="icon"><i class="fas fa-calendar-check"></i></div>
            <small>Today's Collection</small>
            <h2 class="fw-bold mb-0"><?php echo formatCurrency($today_collection); ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-grad-red">
            <div class="icon"><i class="fas fa-exclamation-triangle"></i></div>
            <small>Overdue Loans</small>
            <h2 class="fw-bold mb-0"><?php echo $overdue_loans; ?></h2>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Charts Section -->
    <div class="col-lg-8">
        <div class="card p-4 border-0 rounded-4 shadow-sm mb-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Loan Disbursement (Monthly)</h5>
                <div class="dropdown">
                    <button class="btn btn-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">Last 6 Months</button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">This Year</a></li>
                    </ul>
                </div>
            </div>
            <canvas id="disbursementChart" height="120"></canvas>
        </div>

        <div class="card p-4 border-0 rounded-4 shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Recent Loan Activities</h5>
                <a href="loans.php" class="btn btn-outline-primary btn-sm rounded-pill px-3">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Loan No</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_loans as $loan): ?>
                            <tr>
                                <td class="fw-bold"><?php echo $loan['loan_no']; ?></td>
                                <td><?php echo $loan['full_name']; ?></td>
                                <td><?php echo formatCurrency($loan['loan_amount']); ?></td>
                                <td>
                                    <span class="badge rounded-pill <?php echo $loan['status'] == 'Active' ? 'bg-success' : ($loan['status'] == 'Closed' ? 'bg-secondary' : 'bg-danger'); ?>">
                                        <?php echo $loan['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="view_loan.php?id=<?php echo $loan['id']; ?>" class="btn btn-light btn-sm rounded-circle"><i class="fas fa-eye text-primary"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card p-4 border-0 rounded-4 shadow-sm mb-4">
            <h5 class="fw-bold mb-4">Loan Distribution</h5>
            <canvas id="statusPieChart" height="250"></canvas>
        </div>

        <div class="card p-4 border-0 rounded-4 shadow-sm bg-secondary-custom text-white">
            <h6 class="fw-bold mb-3"><i class="fas fa-bell me-2"></i> Quick Actions</h6>
            <div class="d-grid gap-2">
                <a href="loans.php?new=1" class="btn btn-gold text-white fw-bold"><i class="fas fa-plus-circle me-2"></i> New Gold Loan</a>
                <a href="customers.php?add=1" class="btn btn-light fw-bold"><i class="fas fa-user-plus me-2"></i> Add Customer</a>
                <a href="repayments.php" class="btn btn-outline-light"><i class="fas fa-money-bill-wave me-2"></i> Collect Payment</a>
            </div>
        </div>
    </div>
</div>

<script>
    // Disbursement Chart
    const ctx = document.getElementById('disbursementChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Amount (₹)',
                data: [120000, 190000, 300000, 50000, 200000, 300000],
                backgroundColor: '#D4AF37',
                borderRadius: 5
            }]
        },
        options: {
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Pie Chart
    const pieCtx = document.getElementById('statusPieChart').getContext('2d');
    new Chart(pieCtx, {
        type: 'doughnut',
        data: {
            labels: ['Active', 'Closed', 'Overdue'],
            datasets: [{
                data: [<?php echo $total_active_loans; ?>, <?php echo $total_closed_loans; ?>, <?php echo $overdue_loans; ?>],
                backgroundColor: ['#28a745', '#6c757d', '#dc3545'],
                borderWidth: 0
            }]
        },
        options: {
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>