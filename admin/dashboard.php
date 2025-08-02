<?php include 'includes/dbcon.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container mt-4">
  <h4>Admin Dashboard</h4>
  <div class="row text-center">
    <div class="col-md-3">
      <div class="card p-3">
        <p>Total Users</p>
        <h3>
          <?php
            $res = $conn->query("SELECT COUNT(*) AS total FROM users");
            echo $res->fetch_assoc()['total'];
          ?>
        </h3>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3 bg-primary-subtle">
        <p>Total Customers</p>
        <h3>
          <?php
            $res = $conn->query("SELECT COUNT(*) AS total FROM customers");
            echo $res->fetch_assoc()['total'];
          ?>
        </h3>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3 bg-warning-subtle">
        <p>Total Orders</p>
        <h3>
          <?php
            $res = $conn->query("SELECT COUNT(*) AS total FROM orders");
            echo $res->fetch_assoc()['total'];
          ?>
        </h3>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3 bg-success-subtle">
        <p>Total Revenue</p>
        <h3>
          <?php
            $res = $conn->query("SELECT SUM(amount) AS total FROM orders");
            echo "$" . number_format($res->fetch_assoc()['total'], 2);
          ?>
        </h3>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
