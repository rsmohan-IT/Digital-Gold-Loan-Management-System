<?php
require_once __DIR__ . '/includes/header.php';

// Handle Add Customer
if (isset($_POST['add_customer'])) {
    $full_name = sanitize($_POST['full_name']);
    $mobile = sanitize($_POST['mobile']);
    $aadhaar_no = sanitize($_POST['aadhaar_no']);
    $address = sanitize($_POST['address']);
    $occupation = sanitize($_POST['occupation']);
    $customer_code = generateCode('CUST', 'customers', 'customer_code');

    // Handle File Upload
    $photo = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $photo = 'cust_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['photo']['tmp_name'], 'uploads/' . $photo);
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO customers (customer_code, full_name, mobile, aadhaar_no, address, occupation, photo) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$customer_code, $full_name, $mobile, $aadhaar_no, $address, $occupation, $photo]);
        $_SESSION['success'] = "Customer added successfully!";
        echo "<script>window.location.href='customers.php';</script>";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }
}

$customers = $pdo->query("SELECT * FROM customers ORDER BY id DESC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Customer Management</h4>
    <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
        <i class="fas fa-plus-circle me-2"></i> Add New Customer
    </button>
</div>

<?php displayAlert(); ?>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle datatable">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Photo</th>
                        <th>Full Name</th>
                        <th>Mobile</th>
                        <th>Aadhaar</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $row): ?>
                        <tr>
                            <td class="fw-bold text-primary"><?php echo $row['customer_code']; ?></td>
                            <td>
                                <img src="<?php echo $row['photo'] ? 'uploads/' . $row['photo'] : 'https://ui-avatars.com/api/?name=' . urlencode($row['full_name']); ?>" class="rounded-circle" width="40" height="40" style="object-fit: cover;">
                            </td>
                            <td><?php echo $row['full_name']; ?></td>
                            <td><?php echo $row['mobile']; ?></td>
                            <td><?php echo $row['aadhaar_no']; ?></td>
                            <td><?php echo formatDate($row['created_at']); ?></td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm rounded-circle" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu shadow">
                                        <li><a class="dropdown-item" href="view_customer.php?id=<?php echo $row['id']; ?>"><i class="fas fa-eye me-2"></i> View Profile</a></li>
                                        <li><a class="dropdown-item text-primary" href="#"><i class="fas fa-edit me-2"></i> Edit</a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item text-danger" href="#"><i class="fas fa-trash me-2"></i> Delete</a></li>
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

<!-- Add Customer Modal -->
<div class="modal fade" id="addCustomerModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Register New Customer</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="customers.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="full_name" class="form-control" placeholder="Enter full name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Mobile Number <span class="text-danger">*</span></label>
                            <input type="text" name="mobile" class="form-control" placeholder="10-digit mobile" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Aadhaar / ID Number</label>
                            <input type="text" name="aadhaar_no" class="form-control" placeholder="Enter ID number">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Occupation</label>
                            <input type="text" name="occupation" class="form-control" placeholder="E.g. Business, Salaried">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label fw-bold">Address</label>
                            <textarea name="address" class="form-control" rows="2" placeholder="Full residential address"></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Profile Photo</label>
                            <input type="file" name="photo" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_customer" class="btn btn-primary rounded-pill px-4">Register Customer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>