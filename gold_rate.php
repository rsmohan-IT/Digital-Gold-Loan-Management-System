<?php
require_once __DIR__ . '/includes/header.php';

// Update Gold Rate
if (isset($_POST['update_rate'])) {
    $new_rate = $_POST['rate_per_gram'];
    $stmt = $pdo->prepare("INSERT INTO gold_rates (rate_per_gram) VALUES (?)");
    $stmt->execute([$new_rate]);
    $_SESSION['success'] = "Gold rate updated successfully!";
    echo "<script>window.location.href='gold_rate.php';</script>";
}

$history = $pdo->query("SELECT * FROM gold_rates ORDER BY id DESC LIMIT 20")->fetchAll();
?>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <h4 class="fw-bold mb-4">Gold Rate Management</h4>
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-3">Update Daily Rate</h5>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Gold Rate (Per Gram)</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-gold text-white border-0">₹</span>
                        <input type="number" name="rate_per_gram" class="form-control border-0 bg-light" value="<?php echo getGoldRate(); ?>" step="0.01" required>
                    </div>
                </div>
                <button type="submit" name="update_rate" class="btn btn-primary w-100 rounded-pill py-3 fw-bold">Update Master Rate</button>
            </form>
            <div class="mt-4 p-3 bg-light rounded-3 border-start border-primary border-4">
                <small class="text-muted d-block">Last Updated</small>
                <span class="fw-bold"><?php echo date('d M Y, h:i A', strtotime($history[0]['updated_at'])); ?></span>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 overlay-scroll" style="max-height: 500px; overflow-y: auto;">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Rate History</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Date & Time</th>
                                <th>Rate (1g)</th>
                                <th>Trend</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($history as $index => $row): ?>
                                <tr>
                                    <td><?php echo date('d M Y, h:i A', strtotime($row['updated_at'])); ?></td>
                                    <td class="fw-bold text-primary">₹ <?php echo number_format($row['rate_per_gram'], 2); ?></td>
                                    <td>
                                        <?php
                                        if (isset($history[$index + 1])) {
                                            if ($row['rate_per_gram'] > $history[$index + 1]['rate_per_gram']) {
                                                echo '<i class="fas fa-caret-up text-success"></i>';
                                            } elseif ($row['rate_per_gram'] < $history[$index + 1]['rate_per_gram']) {
                                                echo '<i class="fas fa-caret-down text-danger"></i>';
                                            } else {
                                                echo '<i class="fas fa-minus text-muted"></i>';
                                            }
                                        }
                                        ?>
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

<?php require_once __DIR__ . '/includes/footer.php'; ?>