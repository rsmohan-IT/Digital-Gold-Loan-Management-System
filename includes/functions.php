<?php
// Authentication Check
function checkLogin()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}

function isAdmin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'Admin';
}

// Redirect if already logged in
function redirectIfLoggedIn()
{
    if (isset($_SESSION['user_id'])) {
        header("Location: index.php");
        exit();
    }
}

// Sanitize Input
function sanitize($data)
{
    return htmlspecialchars(strip_tags(trim($data)));
}

// Format Currency
function formatCurrency($amount)
{
    return '₹' . number_format($amount, 2);
}

// Format Date
function formatDate($date)
{
    return date('d-m-Y', strtotime($date));
}

// Generate Unique Codes
function generateCode($prefix, $table, $column)
{
    global $pdo;
    $today = date('Ymd');
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM $table WHERE $column LIKE ?");
    $stmt->execute([$prefix . $today . '%']);
    $count = $stmt->fetchColumn();
    $sequence = str_pad($count + 1, 4, '0', STR_PAD_LEFT);
    return $prefix . $today . $sequence;
}

// Display Alert Messages
function displayAlert()
{
    if (isset($_SESSION['success'])) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                ' . $_SESSION['success'] . '
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
        unset($_SESSION['success']);
    }
    if (isset($_SESSION['error'])) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                ' . $_SESSION['error'] . '
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
        unset($_SESSION['error']);
    }
}

// System Settings
function getSettings()
{
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM settings LIMIT 1");
    return $stmt->fetch();
}

// Current Gold Rate
function getGoldRate()
{
    global $pdo;
    $stmt = $pdo->query("SELECT rate_per_gram FROM gold_rates ORDER BY id DESC LIMIT 1");
    return $stmt->fetchColumn();
}
