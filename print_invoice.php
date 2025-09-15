<?php 
include "db.php"; 
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch invoice
$result = $conn->query("SELECT * FROM invoices WHERE id=$id");
$invoice = $result && $result->num_rows > 0 ? $result->fetch_assoc() : null;

// Fetch items
$items = $conn->query("SELECT * FROM invoice_items WHERE invoice_id=$id");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Print Invoice</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <style>
    body { font-family: Arial, sans-serif; }
    .invoice-box {
      padding: 20px;
      border: 1px solid #ccc;
      margin: auto;
      max-width: 800px;
    }
    .table th, .table td { vertical-align: middle; }
  </style>
  <script>
    window.onload = function() { window.print(); }
  </script>
</head>
<body>
  <div class="invoice-box">
    <?php if($invoice): ?>
      <h2>Invoice #<?php echo $invoice['invoice_number']; ?></h2>
      <p><strong>Created At:</strong> <?php echo $invoice['created_at']; ?></p>
      <hr>

      <h4>Items</h4>
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>#</th>
            <th>Item</th>
            <th>Qty</th>
            <th>Rate</th>
            <th>Amount</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $i = 1;
          $grand_total = 0;
          if ($items && $items->num_rows > 0) {
              while ($row = $items->fetch_assoc()) {
                  $grand_total += $row['amount'];
                  echo "<tr>
                          <td>{$i}</td>
                          <td>{$row['item_name']}</td>
                          <td>{$row['quantity']}</td>
                          <td>{$row['rate']}</td>
                          <td>{$row['amount']}</td>
                        </tr>";
                  $i++;
              }
          } else {
              echo "<tr><td colspan='5' class='text-center'>No items found</td></tr>";
          }
          ?>
          <tr>
            <td colspan="4" class="text-end"><strong>Grand Total</strong></td>
            <td><strong><?php echo $grand_total; ?></strong></td>
          </tr>
        </tbody>
      </table>
    <?php else: ?>
      <div class="alert alert-danger">❌ Invoice not found!</div>
    <?php endif; ?>
  </div>
</body>
</html>
