<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once 'includes/dbcon.php';
include_once 'includes/header.php';
include_once 'includes/navbar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sales Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <!-- Top Welcome -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Welcome, <?php echo $_SESSION['name']; ?>!</h2>
        <span class="text-muted"><i class="bi bi-person-circle me-1"></i>Logged in</span>
    </div>

    <!-- Navigation Tabs -->
    <ul class="nav nav-tabs mb-4">
        <li class="nav-item">
            <a class="nav-link active" href="#">Orders</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">Invoices</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">Customers</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">Reports</a>
        </li>
    </ul>

    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center p-3">
                <h6 class="text-muted">Total Orders</h6>
                <h3 class="fw-bold">0</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center p-3">
                <h6 class="text-muted">Pending Orders</h6>
                <h3 class="text-warning fw-bold">0</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center p-3">
                <h6 class="text-muted">Completed</h6>
                <h3 class="text-success fw-bold">0</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center p-3">
                <h6 class="text-muted">Revenue</h6>
                <h3 class="fw-bold">$0.00</h3>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold">Recent Orders</h5>
                <div class="d-flex align-items-center">
                    <button class="btn btn-primary me-2"><i class="bi bi-plus-circle me-1"></i>New Order</button>
                    <input type="text" class="form-control" placeholder="Search orders..." style="width: 200px;">
                </div>
            </div>
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Sample Rows -->
                    <tr>
                        <td>#ORD-001</td>
                        <td>Sample Name</td>
                        <td>2025-01-01</td>
                        <td>$0.00</td>
                        <td><span class="badge bg-success">Completed</span></td>
                        <td>
                            <a href="#" class="text-primary">View</a> |
                            <a href="#" class="text-secondary">Edit</a>
                        </td>
                    </tr>
                    <tr>
                        <td>#ORD-002</td>
                        <td>Sample Name</td>
                        <td>2025-01-01</td>
                        <td>$0.00</td>
                        <td><span class="badge bg-warning text-dark">Pending</span></td>
                        <td>
                            <a href="#" class="text-primary">View</a> |
                            <a href="#" class="text-secondary">Edit</a>
                        </td>
                    </tr>
                    <tr>
                        <td>#ORD-003</td>
                        <td>Sample Name</td>
                        <td>2025-01-01</td>
                        <td>$0.00</td>
                        <td><span class="badge bg-info text-white">Processing</span></td>
                        <td>
                            <a href="#" class="text-primary">View</a> |
                            <a href="#" class="text-secondary">Edit</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include_once 'includes/footer.php'; ?>
