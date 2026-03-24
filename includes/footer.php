    </div> <!-- End padding-4 -->
    </div> <!-- End main-wrapper -->

    <!-- Mobile Bottom Nav -->
    <div class="mobile-nav d-lg-none">
        <a href="index.php" class="mobile-nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
            <i class="fas fa-home"></i>
            <span>Home</span>
        </a>
        <a href="customers.php" class="mobile-nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'customers.php' ? 'active' : ''; ?>">
            <i class="fas fa-users"></i>
            <span>Users</span>
        </a>
        <a href="loans.php" class="mobile-nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'loans.php' ? 'active' : ''; ?>">
            <i class="fas fa-plus-circle"></i>
            <span>New Loan</span>
        </a>
        <a href="repayments.php" class="mobile-nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'repayments.php' ? 'active' : ''; ?>">
            <i class="fas fa-receipt"></i>
            <span>Payments</span>
        </a>
        <a href="reports.php" class="mobile-nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>">
            <i class="fas fa-chart-pie"></i>
            <span>Reports</span>
        </a>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="assets/js/main.js"></script>

    <script>
        $(document).ready(function() {
            $('.datatable').DataTable({
                "order": [
                    [0, "desc"]
                ],
                "pageLength": 10
            });
        });
    </script>

    </body>

    </html>