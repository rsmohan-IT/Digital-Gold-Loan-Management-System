<?php
require_once __DIR__ . '/includes/header.php';

if (!isAdmin()) {
    echo "<div class='alert alert-danger'>Access Denied. Admin only.</div>";
    require_once __DIR__ . '/includes/footer.php';
    exit();
}

if (isset($_POST['update_settings'])) {
    $company_name = sanitize($_POST['company_name']);
    $address = sanitize($_POST['address']);
    $interest = $_POST['default_interest_percent'];
    $fee = $_POST['default_processing_fee'];

    // Logo Upload
    $logo = $_POST['current_logo'];
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
        $logo = 'logo_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['logo']['tmp_name'], 'uploads/' . $logo);
    }

    $stmt = $pdo->prepare("UPDATE settings SET company_name = ?, address = ?, logo = ?, default_interest_percent = ?, default_processing_fee = ? WHERE id = 1");
    $stmt->execute([$company_name, $address, $logo, $interest, $fee]);
    $_SESSION['success'] = "Settings updated successfully!";
    echo "<script>window.location.href='settings.php';</script>";
}

$settings = getSettings();
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <h4 class="fw-bold mb-4">System Settings</h4>
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="bg-deepblue p-4">
                <h5 class="text-white mb-0">Company Profile & Defaults</h5>
            </div>
            <div class="card-body p-4">
                <?php displayAlert(); ?>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="current_logo" value="<?php echo $settings['logo']; ?>">

                    <div class="row g-3">
                        <div class="col-12 text-center mb-3">
                            <img src="<?php echo $settings['logo'] ? 'uploads/' . $settings['logo'] : 'https://ui-avatars.com/api/?name=' . urlencode($settings['company_name']); ?>" class="rounded-3 shadow-sm mb-2" width="100" height="100" style="object-fit: contain; background: #f8f9fa;">
                            <div class="mt-2">
                                <label class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    Change Logo <input type="file" name="logo" hidden>
                                </label>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold">Company Name</label>
                            <input type="text" name="company_name" class="form-control" value="<?php echo $settings['company_name']; ?>" required>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold">Office Address</label>
                            <textarea name="address" class="form-control" rows="3"><?php echo $settings['address']; ?></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Default Interest % (Monthly)</label>
                            <input type="number" name="default_interest_percent" class="form-control" step="0.01" value="<?php echo $settings['default_interest_percent']; ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Default Processing Fee</label>
                            <input type="number" name="default_processing_fee" class="form-control" value="<?php echo $settings['default_processing_fee']; ?>">
                        </div>

                        <div class="col-12 mt-4 text-end">
                            <button type="submit" name="update_settings" class="btn btn-primary rounded-pill px-5">Save Configuration</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 mt-4 bg-light">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="fas fa-lock me-2 text-warning"></i> Admin Credentials</h6>
                <p class="small text-muted mb-0">Note: To change your login password, please contact the system administrator or use the database management tool for this version.</p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>