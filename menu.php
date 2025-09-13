<?php
include "db.php";

$where = "1=1";
$params = [];

// Filtering
if (!empty($_GET['cat'])) {
    $where .= " AND c.category_name = ?";
    $params[] = $_GET['cat'];
}
if (!empty($_GET['veg'])) {
    $where .= " AND m.vegetarian = ?";
    $params[] = $_GET['veg'];
}
if (!empty($_GET['spice'])) {
    $where .= " AND m.spice_level = ?";
    $params[] = $_GET['spice'];
}

// Prepare query
$sql = "SELECT m.id, m.name, m.price, m.spice_level, m.vegetarian, c.category_name 
        FROM menu_items m 
        LEFT JOIN categories c ON m.category_id = c.id 
        WHERE $where";
$stmt = $conn->prepare($sql);

// Bind params dynamically
if ($params) {
    $types = str_repeat("s", count($params));
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Heaven’s Kitchen • Menu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    .filter-card{position:sticky;top:1rem}
    .card{border-radius:1rem}
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">Heaven’s <span style="color:#b83f2f">Kitchen</span></a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div id="nav" class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto gap-2">
        <li class="nav-item"><a class="nav-link active" href="menu.php">Menu</a></li>
        <li class="nav-item"><a class="nav-link" href="reservation.php">Reserve</a></li>
        <li class="nav-item"><a class="btn btn-sm btn-dark" href="checkout.php">Cart <span class="badge bg-light text-dark" id="cartCount">0</span></a></li>
      </ul>
    </div>
  </div>
</nav>

<main class="container my-4">
  <div class="row g-4">
    <!-- Filters -->
    <aside class="col-lg-3">
      <div class="card filter-card p-3">
        <h5 class="mb-3">Filters</h5>
        <form method="get">
          <input type="search" class="form-control mb-3" name="q" placeholder="Search dishes…" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" />
          <div class="mb-3">
            <label class="form-label">Category</label>
            <select class="form-select" name="cat">
              <option value="">All</option>
              <?php
              $cats = $conn->query("SELECT * FROM categories");
              while($c=$cats->fetch_assoc()){
                  $sel = ($_GET['cat']??'')==$c['category_name']?'selected':'';
                  echo "<option $sel>{$c['category_name']}</option>";
              }
              ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Vegetarian</label>
            <select class="form-select" name="veg">
              <option value="">Any</option>
              <option value="yes" <?php if(($_GET['veg']??'')==='yes') echo 'selected'; ?>>Yes</option>
              <option value="no" <?php if(($_GET['veg']??'')==='no') echo 'selected'; ?>>No</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Spice</label>
            <select class="form-select" name="spice">
              <option value="">Any</option>
              <option value="Mild">Mild</option>
              <option value="Medium">Medium</option>
              <option value="Hot">Hot</option>
            </select>
          </div>
          <button class="btn btn-dark w-100">Apply Filters</button>
        </form>
      </div>
    </aside>

    <!-- Items -->
    <section class="col-lg-9">
      <div class="row g-3" id="grid">
        <?php if($result->num_rows>0): ?>
          <?php while($row=$result->fetch_assoc()): ?>
            <div class="col-sm-6 col-lg-4">
              <article class="card h-100">
                <div class="card-body">
                  <h3 class="h6 mb-1"><?= $row['name'] ?></h3>
                  <p class="small text-muted mb-2"><?= $row['category_name'] ?> <?= $row['spice_level'] ? '• '.$row['spice_level']:'' ?> <?= $row['vegetarian']==='yes'?'• Veg':'' ?></p>
                  <div class="d-flex justify-content-between align-items-center">
                    <strong>R<?= $row['price'] ?></strong>
                    <button class="btn btn-sm btn-outline-dark" onclick="addToCart('<?= $row['name'] ?>', <?= $row['price'] ?>)">Add</button>
                  </div>
                </div>
              </article>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <p>No items found.</p>
        <?php endif; ?>
      </div>
    </section>
  </div>
</main>

<script>
  let cart = JSON.parse(sessionStorage.getItem('cart') || '[]');
  document.getElementById('cartCount').textContent = cart.length;

  function addToCart(name, price){
    cart.push({name, price});
    sessionStorage.setItem('cart', JSON.stringify(cart));
    document.getElementById('cartCount').textContent = cart.length;
  }
</script>
</body>
</html>
