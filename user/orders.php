<?php include 'includes/dbcon.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container mt-4">
  <h4>Orders</h4>

  <table class="table mt-3">
    <thead>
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
      <?php
      $query = "SELECT orders.id, customers.name AS customer, order_date, amount, status 
                FROM orders 
                JOIN customers ON orders.customer_id = customers.id";
      $result = $conn->query($query);
      while ($row = $result->fetch_assoc()):
      ?>
        <tr>
          <td>#ORD-<?= $row['id'] ?></td>
          <td><?= $row['customer'] ?></td>
          <td><?= $row['order_date'] ?></td>
          <td>$<?= number_format($row['amount'], 2) ?></td>
          <td><span class="badge bg-<?= 
              ($row['status'] == 'Completed') ? 'success' : 
              (($row['status'] == 'Pending') ? 'warning text-dark' : 'primary') ?>">
              <?= $row['status'] ?>
          </span></td>
          <td><a href="#">View</a> | <a href="#">Edit</a></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<?php include 'includes/footer.php'; ?>
