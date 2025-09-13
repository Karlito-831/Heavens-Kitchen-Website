<?php
include "db.php";

$featured = $conn->query("SELECT * FROM menu_items WHERE special=1 LIMIT 4");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Heaven’s Kitchen • Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    :root { --brand: #b83f2f; --ink:#222; }
    body{color:var(--ink)}
    .navbar-brand span{color:var(--brand);font-weight:700}
    .hero{background:#faf5f3;border:1px solid #eee;border-radius:1rem}
    .card{border-radius:1rem}
    .pill{background:#fff;border:1px solid #eee;border-radius:999px;padding:.5rem 1rem}
    footer{border-top:1px solid #eee}
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">Heaven’s <span>Kitchen</span></a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div id="nav" class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
        <li class="nav-item"><a class="nav-link" href="menu.php">Menu</a></li>
        <li class="nav-item"><a class="nav-link" href="reservation.php">Reserve</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        <li class="nav-item">
          <a class="btn btn-sm btn-dark" href="checkout.php" aria-label="View cart">Cart <span class="badge bg-light text-dark ms-1" id="cartCount">0</span></a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<main class="container my-4">
  <!-- Hero / Specials -->
  <section class="hero p-4 p-md-5 mb-4">
    <div class="row g-4 align-items-center">
      <div class="col-md-7">
        <h1 class="fw-bold">Daily Specials & Combos</h1>
        <p class="lead">Freshly prepared South African & Indian fusion cuisine. Order for pickup or dine-in. Earn loyalty points on every order.</p>
        <div class="d-flex gap-2">
          <a href="menu.php" class="btn btn-dark">Order Now</a>
          <a href="reservation.php" class="btn btn-outline-dark">Reserve a Table</a>
        </div>
      </div>
      <div class="col-md-5">
        <div class="bg-white border rounded-4 p-3">
          <h5 class="mb-3">Today’s Promo</h5>
          <ul class="list-unstyled mb-0">
            <li class="d-flex justify-content-between"><span>Butter Chicken Combo</span><strong>R99</strong></li>
            <li class="d-flex justify-content-between"><span>Veg Thali</span><strong>R79</strong></li>
            <li class="d-flex justify-content-between"><span>2x Quarter Bunny (Mutton)</span><strong>R110</strong></li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Featured Items -->
  <section aria-labelledby="feat">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <h2 id="feat" class="h4">Featured Dishes</h2>
      <a href="menu.php" class="link-dark">See full menu →</a>
    </div>
    <div class="row g-3">
      <?php while($row = $featured->fetch_assoc()): ?>
      <div class="col-sm-6 col-lg-3">
        <article class="card h-100">
          <img src="https://via.placeholder.com/600x400?text=<?= urlencode($row['name']) ?>" class="card-img-top" alt="<?= $row['name'] ?>">
          <div class="card-body">
            <h3 class="h6"><?= $row['name'] ?></h3>
            <p class="small text-muted mb-2"><?= $row['description'] ?? '' ?></p>
            <div class="d-flex justify-content-between align-items-center">
              <strong>R<?= $row['price'] ?></strong>
              <button class="btn btn-sm btn-outline-dark" onclick="addToCart('<?= $row['name'] ?>', <?= $row['price'] ?>)">Add</button>
            </div>
          </div>
        </article>
      </div>
      <?php endwhile; ?>
    </div>
  </section>
</main>

<footer id="contact" class="py-4 bg-white mt-5">
  <div class="container">
    <div class="row g-3">
      <div class="col-md-4">
        <h6 class="fw-bold">Heaven’s Kitchen</h6>
        <p class="mb-1 small">Shop 12, Kyalami Downs Shopping Centre</p>
        <p class="small mb-0">Tel: 011 039 0401</p>
      </div>
      <div class="col-md-4">
        <h6 class="fw-bold">Hours</h6>
        <p class="small mb-0">Mon–Sat: 9 am–8 pm</p>
        <p class="small mb-0">Sunday: 9 am–6 pm</p>
      </div>
      <div class="col-md-4">
        <h6 class="fw-bold">Find Us</h6>
        <div class="ratio ratio-16x9 border rounded-4">
          <iframe title="Map" src="https://maps.google.com/maps?q=Kyalami%20Downs%20Shopping%20Centre&t=&z=15&ie=UTF8&iwloc=&output=embed"></iframe>
        </div>
      </div>
    </div>
  </div>
</footer>

<script>
  let cart = JSON.parse(sessionStorage.getItem('cart') || '[]');
  document.getElementById('cartCount').textContent = cart.length;

  function addToCart(name, price){
    cart.push({name, price});
    sessionStorage.setItem('cart', JSON.stringify(cart));
    document.getElementById('cartCount').textContent = cart.length;
  }
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
