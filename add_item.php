<?php
include "db.php";

$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = $_POST['name'];
    $category = $_POST['category'];
    $price    = $_POST['price'];
    $special  = isset($_POST['special']) ? 1 : 0;

    $stmt = $conn->prepare("INSERT INTO menu_items (name, category_id, price, special) VALUES (?,?,?,?)");
    $stmt->bind_param("sidi", $name, $category, $price, $special);
    if ($stmt->execute()) {
        $message = "Item added successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Menu Item</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
  <h3>Add Menu Item</h3>
  <?php if($message): ?>
    <div class="alert alert-info"><?= $message ?></div>
  <?php endif; ?>
  <form method="post">
    <div class="mb-3">
      <label class="form-label">Item Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Category</label>
      <select name="category" class="form-select" required>
        <?php
        $cats = $conn->query("SELECT * FROM categories");
        while($c = $cats->fetch_assoc()){
          echo "<option value='{$c['id']}'>{$c['category_name']}</option>";
        }
        ?>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Price (R)</label>
      <input type="number" step="0.01" name="price" class="form-control" required>
    </div>
    <div class="form-check mb-3">
      <input class="form-check-input" type="checkbox" name="special" id="special">
      <label class="form-check-label" for="special">Special Item?</label>
    </div>
    <button class="btn btn-dark" type="submit">Add Item</button>
    <a href="admin.php?view=menu" class="btn btn-secondary">Back</a>
  </form>
</body>
</html>
