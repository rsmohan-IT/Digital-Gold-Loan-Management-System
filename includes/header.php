<?php
require_once __DIR__ . '/../config/db.php';
checkLogin(); // Ensure user is logged in before any HTML output
$settings = getSettings();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $settings['company_name']; ?> - Digital Gold Loan System</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <img src="<?php echo $settings['logo'] ? 'uploads/' . $settings['logo'] : 'https://ui-avatars.com/api/?name=' . urlencode($settings['company_name']) . '&background=D4AF37&color=fff'; ?>" alt="Logo">
            <h6 class="text-white mt-2"><?php echo $settings['company_name']; ?></h6>
            <span class="badge bg-gold">Finance Admin</span>
        </div>
        <ul class="sidebar-menu">
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                <a href="index.php"><i class="fas fa-th-large"></i> Dashboard</a>
            </li>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'customers.php' ? 'active' : ''; ?>">
                <a href="customers.php"><i class="fas fa-users"></i> Customers</a>
            </li>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'loans.php' ? 'active' : ''; ?>">
                <a href="loans.php"><i class="fas fa-coins"></i> Gold Loans</a>
            </li>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'repayments.php' ? 'active' : ''; ?>">
                <a href="repayments.php"><i class="fas fa-hand-holding-usd"></i> Repayments</a>
            </li>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'gold_rate.php' ? 'active' : ''; ?>">
                <a href="gold_rate.php"><i class="fas fa-chart-line"></i> Gold Rate</a>
            </li>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>">
                <a href="reports.php"><i class="fas fa-file-invoice-dollar"></i> Reports</a>
            </li>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>">
                <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
            </li>
            <li>
                <a href="logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </li>
        </ul>
    </div>

    <div class="main-wrapper">
        <nav class="top-navbar">
            <div class="d-flex align-items-center">
                <button class="btn d-lg-none me-3" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h5 class="mb-0 fw-bold">Welcome, <?php echo $_SESSION['full_name'] ?? 'Admin'; ?></h5>
            </div>
            <div class="d-flex align-items-center">
                <div class="me-4 text-end d-none d-md-block">
                    <small class="text-muted d-block">Today's Gold Rate</small>
                    <span class="fw-bold text-gold">₹ <?php echo number_format(getGoldRate(), 2); ?>/g</span>
                </div>
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['full_name'] ?? 'Admin'); ?>" width="40" height="40" class="rounded-circle me-2">
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li><a class="dropdown-item" href="settings.php"><i class="fas fa-user-cog me-2"></i> Profile</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </nav>
        <div class="p-4">