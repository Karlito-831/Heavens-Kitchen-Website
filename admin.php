<?php
// admin.php
include "db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Heaven’s Kitchen • Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    .sidebar{min-height:100vh}
    .card{border-radius:1rem}
  </style>
</head>
<body>
<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <aside class="col-md-3 col-lg-2 bg-light sidebar p-3">
      <h5 class="fw-bold mb-3">Admin</h5>
      <div class="list-group">
        <a href="?view=menu" class="list-group-item list-group-item-action <?php if(!isset($_GET['view']) || $_GET['view']=='menu') echo 'active'; ?>">Menu Items</a>
        <a href="?view=orders" class="list-group-item list-group-item-action <?php if(isset($_GET['view']) && $_GET['view']=='orders') echo 'active'; ?>">Orders</a>
        <a href="?view=reservations" class="list-group-item list-group-item-action <?php if(isset($_GET['view']) && $_GET['view']=='reservations') echo 'active'; ?>">Reservations</a>
      </div>
    </aside>

    <!-- Main Content -->
    <main class="col-md-9 col-lg-10 p-4">
      <?php
      $view = $_GET['view'] ?? 'menu';

      // ===== MENU ITEMS =====
      if ($view === 'menu') {
          echo '<div class="card p-3">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5>Menu Items</h5>
                    <a href="add_item.php" class="btn btn-dark btn-sm">Add Item</a>
                  </div>
                  <div class="table-responsive">
                    <table class="table align-middle">
                      <thead><tr><th>Name</th><th>Category</th><th>Price</th><th>Special</th><th></th></tr></thead>
                      <tbody>';
          
          $sql = "SELECT m.id, m.name, c.category_name, m.price, m.special
                  FROM menu_items m 
                  LEFT JOIN categories c ON m.category_id = c.id";
          $result = $conn->query($sql);
          if ($result && $result->num_rows > 0) {
              while($row = $result->fetch_assoc()){
                  echo "<tr>
                          <td>{$row['name']}</td>
                          <td>{$row['category_name']}</td>
                          <td>R{$row['price']}</td>
                          <td>".($row['special'] ? 'Yes':'No')."</td>
                          <td class='text-end'>
                            <a href='edit_item.php?id={$row['id']}' class='btn btn-sm btn-outline-secondary'>Edit</a>
                            <a href='delete_item.php?id={$row['id']}' class='btn btn-sm btn-outline-danger'>Delete</a>
                          </td>
                        </tr>";
              }
          } else {
              echo "<tr><td colspan='5'>No menu items found.</td></tr>";
          }
          echo '      </tbody></table></div></div>';
      }

      // ===== ORDERS =====
      elseif ($view === 'orders') {
          echo '<div class="card p-3">
                  <h5>Orders</h5>
                  <div class="table-responsive">
                    <table class="table align-middle">
                      <thead><tr><th>#</th><th>Customer</th><th>Total</th><th>Status</th><th>Payment</th><th>Created</th><th></th></tr></thead>
                      <tbody>';
          
          $sql = "SELECT * FROM orders ORDER BY created_at DESC";
          $result = $conn->query($sql);
          if ($result && $result->num_rows > 0) {
              while($row = $result->fetch_assoc()){
                  echo "<tr>
                          <td>{$row['id']}</td>
                          <td>{$row['customer_name']}</td>
                          <td>R{$row['total']}</td>
                          <td>{$row['status']}</td>
                          <td>{$row['payment_method']}</td>
                          <td>{$row['created_at']}</td>
                          <td class='text-end'>
                            <a href='view_order.php?id={$row['id']}' class='btn btn-sm btn-outline-secondary'>View</a>
                          </td>
                        </tr>";
              }
          } else {
              echo "<tr><td colspan='7'>No orders found.</td></tr>";
          }
          echo '      </tbody></table></div></div>';
      }

      // ===== RESERVATIONS =====
      elseif ($view === 'reservations') {
          echo '<div class="card p-3">
                  <h5>Reservations</h5>
                  <div class="table-responsive">
                    <table class="table align-middle">
                      <thead><tr><th>#</th><th>Date</th><th>Time</th><th>Party</th><th>Name</th><th>Contact</th><th>Status</th><th></th></tr></thead>
                      <tbody>';
          
          $sql = "SELECT * FROM reservations ORDER BY created_at DESC";
          $result = $conn->query($sql);
          if ($result && $result->num_rows > 0) {
              while($row = $result->fetch_assoc()){
                  echo "<tr>
                          <td>{$row['id']}</td>
                          <td>{$row['res_date']}</td>
                          <td>{$row['res_time']}</td>
                          <td>{$row['party_size']}</td>
                          <td>{$row['customer_name']}</td>
                          <td>{$row['contact']}</td>
                          <td>{$row['status']}</td>
                          <td class='text-end'>
                            <a href='approve_res.php?id={$row['id']}' class='btn btn-sm btn-outline-success'>Approve</a>
                            <a href='cancel_res.php?id={$row['id']}' class='btn btn-sm btn-outline-danger'>Cancel</a>
                          </td>
                        </tr>";
              }
          } else {
              echo "<tr><td colspan='8'>No reservations found.</td></tr>";
          }
          echo '      </tbody></table></div></div>';
      }
      ?>
    </main>
  </div>
</div>
</body>
</html>
