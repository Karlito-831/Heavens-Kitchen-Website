<?php
// checkout.php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $cart       = json_decode($_POST['cart'], true);
    $total      = $_POST['total'];
    $payment    = $_POST['payment'];
    $customer   = $_POST['customer'] ?? "Guest";
    $status     = "New";

    // Insert order
    $stmt = $conn->prepare("INSERT INTO orders (customer_name, total, status, payment_method) VALUES (?,?,?,?)");
    $stmt->bind_param("sdss", $customer, $total, $status, $payment);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    // Insert items, validating against DB
    foreach ($cart as $item) {
        $name  = $item['name'];
        $price = $item['price'];

        // Verify item exists in DB
        $check = $conn->prepare("SELECT price FROM menu_items WHERE name=? LIMIT 1");
        $check->bind_param("s", $name);
        $check->execute();
        $result = $check->get_result();
        if ($row = $result->fetch_assoc()) {
            $db_price = $row['price'];
        } else {
            $db_price = $price; // fallback to submitted
        }

        $stmt2 = $conn->prepare("INSERT INTO cart_items (order_id, item_name, price) VALUES (?,?,?)");
        $stmt2->bind_param("isd", $order_id, $name, $db_price);
        $stmt2->execute();
    }

    echo "success";
    exit; 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Heaven’s Kitchen • Checkout</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>.card{border-radius:1rem}</style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">Heaven’s <span style="color:#b83f2f">Kitchen</span></a>
  </div>
</nav>

<main class="container my-4">
  <div class="row g-4">
    <!-- Cart Items -->
    <section class="col-lg-7">
      <div class="card p-3 mb-3">
        <h5>Items</h5>
        <ul class="list-group list-group-flush" id="items"></ul>
      </div>

      <!-- Customization -->
      <div class="card p-3 mb-3">
        <h5>Customization</h5>
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Spice Level</label>
            <select class="form-select" id="spice"><option>Mild</option><option>Medium</option><option>Hot</option></select>
          </div>
          <div class="col-md-8">
            <label class="form-label">Add-ons</label>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" value="R10" id="cheese"><label class="form-check-label" for="cheese">Extra Cheese (+R10)</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" value="R8" id="naan"><label class="form-check-label" for="naan">Garlic Naan (+R8)</label>
            </div>
          </div>
          <div class="col-12">
            <label class="form-label">Allergy Notes</label>
            <textarea class="form-control" id="allergy" rows="2" placeholder="e.g., no nuts, lactose-free"></textarea>
          </div>
        </div>
      </div>

      <!-- Loyalty -->
      <div class="card p-3 mb-3">
        <h5>Loyalty</h5>
        <div class="d-flex align-items-center gap-3">
          <span>Balance: <strong id="points">120</strong> pts</span>
          <div class="input-group" style="max-width:240px">
            <span class="input-group-text">Redeem</span>
            <input type="number" id="redeem" class="form-control" min="0" step="10" value="0">
            <button class="btn btn-outline-dark" id="applyPoints">Apply</button>
          </div>
        </div>
        <small class="text-muted d-block mt-2">Example rate: 10 pts = R5 off</small>
      </div>
    </section>

    <!-- Payment -->
    <aside class="col-lg-5">
      <div class="card p-3">
        <h5 class="d-flex justify-content-between">Total <span id="total">R0</span></h5>
        <div class="mb-3">
          <label class="form-label">Payment Method</label>
          <select class="form-select" id="payMethod">
            <option value="yoco">Pay Online (Yoco)</option>
            <option value="onsite">Pay at Restaurant</option>
          </select>
        </div>
        <button class="btn btn-dark w-100 mb-2" id="placeOrder">Place Order</button>
        <div id="confirm" class="alert alert-success d-none" role="alert">
          Order confirmed! Confirmation sent via Email/WhatsApp.
        </div>
      </div>
    </aside>
  </div>
</main>

<script>
  const itemsEl = document.getElementById('items');
  const totalEl = document.getElementById('total');
  let cart = [];
  try { cart = JSON.parse(sessionStorage.getItem('cart')||'[]'); } catch(e){}

  function renderCart(){
    itemsEl.innerHTML = cart.map(c=>`<li class="list-group-item d-flex justify-content-between"><span>${c.name}</span><strong>R${c.price}</strong></li>`).join('') || '<li class="list-group-item">Your cart is empty.</li>';
    updateTotal();
  }

  function updateTotal(){
    const base = cart.reduce((a,b)=>a+b.price,0);
    const addons = (document.getElementById('cheese').checked?10:0) + (document.getElementById('naan').checked?8:0);
    const redeem = parseInt(document.getElementById('redeem').value||0);
    const discount = (redeem/10)*5;
    totalEl.textContent = 'R' + Math.max(0, base + addons - discount);
  }

  ['cheese','naan','redeem'].forEach(id=>document.getElementById(id).addEventListener('change',updateTotal));
  document.getElementById('applyPoints').addEventListener('click',updateTotal);

  document.getElementById('placeOrder').addEventListener('click', ()=>{
    const payment = document.getElementById('payMethod').value;
    const total   = totalEl.textContent.replace('R','');

    fetch('checkout.php', {
      method:'POST',
      headers:{'Content-Type':'application/x-www-form-urlencoded'},
      body:'cart='+encodeURIComponent(JSON.stringify(cart))+'&total='+total+'&payment='+payment
    })
    .then(r=>r.text())
    .then(res=>{
      if(res==='success'){
        document.getElementById('confirm').classList.remove('d-none');
        sessionStorage.removeItem('cart');
        cart = [];
        renderCart();
      } else {
        alert("Error: " + res);
      }
    });
  });

  renderCart();
</script>
</body>
</html>
 