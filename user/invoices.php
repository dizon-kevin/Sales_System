<?php include 'includes/dbcon.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container mt-4">
  <h4>Invoices</h4>

  <?php
  $query = "SELECT invoices.id, invoices.amount, invoices.due_date, invoices.status, customers.name AS customer 
            FROM invoices 
            JOIN orders ON invoices.order_id = orders.id 
            JOIN customers ON orders.customer_id = customers.id";
  $result = $conn->query($query);
  while ($row = $result->fetch_assoc()):
  ?>
    <div class="card p-3 mb-3">
      <div class="d-flex justify-content-between">
        <div>
          <strong>Invoice #INV-<?= $row['id'] ?></strong><br>
          <?= $row['customer'] ?><br>
          Due: <?= date('M d, Y', strtotime($row['due_date'])) ?>
        </div>
        <div class="text-end">
          <strong>$<?= number_format($row['amount'], 2) ?></strong><br>
          <span class="badge bg-<?= 
            ($row['status'] == 'Paid') ? 'success' : 
            (($row['status'] == 'Pending') ? 'warning text-dark' : 'danger') ?>">
            <?= $row['status'] ?>
          </span>
        </div>
      </div>
    </div>
  <?php endwhile; ?>
</div>

<?php include 'includes/footer.php'; ?>
