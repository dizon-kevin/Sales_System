<?php include 'includes/dbcon.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container mt-4">
  <h4>Sales Reports</h4>

  <?php
  $query = "SELECT DATE(order_date) as day, SUM(amount) as total 
            FROM orders 
            GROUP BY DATE(order_date) 
            ORDER BY day DESC 
            LIMIT 10";
  $result = $conn->query($query);
  ?>

  <table class="table mt-3">
    <thead>
      <tr>
        <th>Date</th>
        <th>Total Sales</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['day'] ?></td>
          <td>$<?= number_format($row['total'], 2) ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<?php include 'includes/footer.php'; ?>
