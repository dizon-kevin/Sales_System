<?php include 'includes/dbcon.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container mt-4">
  <h4>Order Tracking</h4>

  <?php
  $query = "SELECT tracking.*, customers.name AS customer 
            FROM tracking 
            JOIN orders ON tracking.order_id = orders.id 
            JOIN customers ON orders.customer_id = customers.id 
            ORDER BY tracking.updated_at DESC";
  $result = $conn->query($query);
  ?>

  <table class="table mt-3">
    <thead>
      <tr>
        <th>Tracking ID</th>
        <th>Customer</th>
        <th>Status</th>
        <th>Last Updated</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td>#TRK-<?= $row['id'] ?></td>
          <td><?= $row['customer'] ?></td>
          <td><?= $row['status'] ?></td>
          <td><?= $row['updated_at'] ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<?php include 'includes/footer.php'; ?>
