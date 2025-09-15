<?php include "db.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PHP CRUD Example</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body class="container mt-4">

  <h2 class="mb-4">PHP CRUD - User Management</h2>

  <!-- Create Form -->
  <form method="POST" action="">
    <div class="row mb-3">
      <div class="col">
        <input type="text" name="username" class="form-control" placeholder="Enter Username" required>
      </div>
      <div class="col">
        <input type="number" name="age" class="form-control" placeholder="Enter Age" required>
      </div>
      <div class="col">
        <input type="text" name="location" class="form-control" placeholder="Enter Location" required>
      </div>
      <div class="col">
        <button type="submit" name="create" class="btn btn-success">Add User</button>
      </div>
    </div>
  </form>

  <?php
  // CREATE
  if (isset($_POST['create'])) {
      $username = $_POST['username'];
      $age = $_POST['age'];
      $location = $_POST['location'];

      $sql = "INSERT INTO users (username, age, location) VALUES ('$username', '$age', '$location')";
      if ($conn->query($sql) === TRUE) {
          echo "<div class='alert alert-success'>✅ User Added Successfully!</div>";
      } else {
          echo "<div class='alert alert-danger'>❌ Error: " . $conn->error . "</div>";
      }
  }

  // DELETE
  if (isset($_GET['delete'])) {
      $id = $_GET['delete'];
      $conn->query("DELETE FROM users WHERE id=$id");
      echo "<div class='alert alert-danger'>🗑 User Deleted!</div>";
  }

  // UPDATE
  if (isset($_POST['update'])) {
      $id = $_POST['id'];
      $username = $_POST['username'];
      $age = $_POST['age'];
      $location = $_POST['location'];

      $conn->query("UPDATE users SET username='$username', age='$age', location='$location' WHERE id=$id");
      echo "<div class='alert alert-info'>✏ User Updated!</div>";
  }
  ?>

  <!-- Display Users -->
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Age</th>
        <th>Location</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
    <?php
    $result = $conn->query("SELECT * FROM users");
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['username']}</td>
                <td>{$row['age']}</td>
                <td>{$row['location']}</td>
                <td>
                  <a href='?edit={$row['id']}' class='btn btn-primary btn-sm'>Edit</a>
                  <a href='?delete={$row['id']}' class='btn btn-danger btn-sm'>Delete</a>
                </td>
              </tr>";
    }
    ?>
    </tbody>
  </table>

  <!-- Edit Form -->
  <?php
  if (isset($_GET['edit'])) {
      $id = $_GET['edit'];
      $result = $conn->query("SELECT * FROM users WHERE id=$id");
      $row = $result->fetch_assoc();
  ?>
  <h3>Edit User</h3>
  <form method="POST" action="">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    <div class="row mb-3">
      <div class="col">
        <input type="text" name="username" class="form-control" value="<?php echo $row['username']; ?>" required>
      </div>
      <div class="col">
        <input type="number" name="age" class="form-control" value="<?php echo $row['age']; ?>" required>
      </div>
      <div class="col">
        <input type="text" name="location" class="form-control" value="<?php echo $row['location']; ?>" required>
      </div>
      <div class="col">
        <button type="submit" name="update" class="btn btn-warning">Update User</button>
      </div>
    </div>
  </form>
  <?php } ?>

<hr>
<h2 class="mb-4">Invoice Management</h2>

<!-- Button trigger modal -->
<button type="button" class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#invoiceModal">
  ➕ Add Invoice
</button>

<!-- Invoice Modal -->
<div class="modal fade" id="invoiceModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST" action="">
        <div class="modal-header">
          <h5 class="modal-title">Create Invoice</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="text" name="invoice_number" class="form-control mb-3" placeholder="Invoice Number" required>

          <table class="table table-bordered" id="itemsTable">
            <thead>
              <tr>
                <th>Item Name</th>
                <th>Qty</th>
                <th>Rate</th>
                <th>Amount</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><input type="text" name="item_name[]" class="form-control" required></td>
                <td><input type="number" name="quantity[]" class="form-control" value="1" required></td>
                <td><input type="number" step="0.01" name="rate[]" class="form-control" value="0" required></td>
                <td><input type="number" step="0.01" name="amount[]" class="form-control" value="0" readonly></td>
                <td><button type="button" class="btn btn-danger btn-sm removeRow">X</button></td>
              </tr>
            </tbody>
          </table>
          <button type="button" class="btn btn-secondary mb-2" id="addItem">➕ Add Item</button>
        </div>
        <div class="modal-footer">
          <button type="submit" name="create_invoice" class="btn btn-primary">Save Invoice</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
// Calculate amount automatically
document.addEventListener('input', function(e) {
  if(e.target.name === 'quantity[]' || e.target.name === 'rate[]') {
    let row = e.target.closest('tr');
    let qty = parseFloat(row.querySelector('[name="quantity[]"]').value) || 0;
    let rate = parseFloat(row.querySelector('[name="rate[]"]').value) || 0;
    row.querySelector('[name="amount[]"]').value = (qty * rate).toFixed(2);
  }
});

// Add new row
document.getElementById('addItem').addEventListener('click', function() {
  let table = document.getElementById('itemsTable').querySelector('tbody');
  let newRow = table.rows[0].cloneNode(true);
  newRow.querySelectorAll('input').forEach(input => input.value = input.name === 'quantity[]' || input.name === 'rate[]' ? '0' : '');
  table.appendChild(newRow);
});

// Remove row
document.addEventListener('click', function(e){
  if(e.target.classList.contains('removeRow')) {
    let tbody = e.target.closest('tbody');
    if(tbody.rows.length > 1) e.target.closest('tr').remove();
  }
});
</script>


   
<?php
// ---------------- INVOICE CRUD ----------------
if (isset($_POST['create_invoice'])) {
    $invoice_number = $_POST['invoice_number'] ?? null;
    $item_names = $_POST['item_name'] ?? [];
    $quantities = $_POST['quantity'] ?? [];
    $rates = $_POST['rate'] ?? [];
    $amounts = $_POST['amount'] ?? [];

    if ($invoice_number && count($item_names) > 0) {
        // Insert invoice header
        $conn->query("INSERT INTO invoices (invoice_number) VALUES ('$invoice_number')");
        $invoice_id = $conn->insert_id;

        // Insert invoice items
        for ($i = 0; $i < count($item_names); $i++) {
            $item = $conn->real_escape_string($item_names[$i]);
            $qty = (int)$quantities[$i];
            $rate = (float)$rates[$i];
            $amt = (float)$amounts[$i];

            $conn->query("INSERT INTO invoice_items (invoice_id, item_name, quantity, rate, amount) 
                          VALUES ('$invoice_id','$item','$qty','$rate','$amt')");
        }

        echo "<div class='alert alert-success'>✅ Invoice Created!</div>";
    } else {
        echo "<div class='alert alert-danger'>❌ Please add at least one item!</div>";
    }
}

// DELETE INVOICE
if (isset($_GET['delete_invoice'])) {
    $id = (int)$_GET['delete_invoice'];

    // First delete related items
    $conn->query("DELETE FROM invoice_items WHERE invoice_id=$id");

    // Then delete invoice header
    if ($conn->query("DELETE FROM invoices WHERE id=$id") === TRUE) {
        echo "<div class='alert alert-danger'>🗑 Invoice Deleted!</div>";
    } else {
        echo "<div class='alert alert-danger'>❌ Error deleting invoice: " . $conn->error . "</div>";
    }
}
?>


  <!-- DISPLAY INVOICES -->
  <table class="table table-striped">
    <thead>
      <tr><th>ID</th><th>Invoice #</th><th>Requirements</th><th>Created</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php
 $result = $conn->query("SELECT * FROM invoices ORDER BY created_at DESC");
while($invoice = $result->fetch_assoc()){
    echo "<tr>
            <td>{$invoice['id']}</td>
            <td>{$invoice['invoice_number']}</td>
            <td>";
    
    // Fetch items
    $items = $conn->query("SELECT * FROM invoice_items WHERE invoice_id={$invoice['id']}");
    while($item = $items->fetch_assoc()){
        echo "{$item['item_name']} ({$item['quantity']} x {$item['rate']}) = {$item['amount']}<br>";
    }
    
    echo "</td>
          <td>{$invoice['created_at']}</td>
          <td>
            <a href='?delete_invoice={$invoice['id']}' class='btn btn-danger btn-sm'>Delete</a>
            <a href='print_invoice.php?id={$invoice['id']}' target='_blank' class='btn btn-secondary btn-sm'>🖨 Print</a>
          </td>
          </tr>";
}

    ?>
    </tbody>
  </table>

</body>
</html>
