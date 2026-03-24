<?php
require_once __DIR__ . '/../config/db.php';

$q = $_GET['q'] ?? '';
if (!empty($q)) {
    $stmt = $pdo->prepare("SELECT id, full_name, mobile FROM customers WHERE full_name LIKE ? OR mobile LIKE ? LIMIT 10");
    $stmt->execute(["%$q%", "%$q%"]);
    echo json_encode($stmt->fetchAll());
} else {
    echo json_encode([]);
}
