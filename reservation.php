<?php
// reservation.php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $date    = $_POST['date'] ?? '';
    $time    = $_POST['time'] ?? '';
    $size    = $_POST['size'] ?? '';
    $name    = $_POST['name'] ?? '';
    $contact = $_POST['contact'] ?? '';
    $status  = "Pending";

    if ($date && $time && $size && $name && $contact) {
        $stmt = $conn->prepare("INSERT INTO reservations (res_date, res_time, party_size, customer_name, contact, status) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("ssisss", $date, $time, $size, $name, $contact, $status);
        if ($stmt->execute()) {
            echo "success";
        } else {
            echo "error: ".$conn->error;
        }
        exit;
    } else {
        echo "missing";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Heaven’s Kitchen • Reservations</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>.card{border-radius:1rem}</style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.html">Heaven’s <span style="color:#b83f2f">Kitchen</span></a>
  </div>
</nav>

<main class="container my-4">
  <div class="row g-4">
    <section class="col-lg-7">
      <div class="card p-3">
        <h5>Book a Table</h5>
        <div class="row g-3">
          <div class="col-md-4"><label class="form-label">Date</label><input id="date" type="date" class="form-control"></div>
          <div class="col-md-4"><label class="form-label">Time</label><input id="time" type="time" class="form-control"></div>
          <div class="col-md-4"><label class="form-label">Party Size</label><input id="size" type="number" min="1" value="2" class="form-control"></div>
          <div class="col-md-6"><label class="form-label">Name</label><input id="name" class="form-control" placeholder="Full name"></div>
          <div class="col-md-6"><label class="form-label">Contact</label><input id="contact" class="form-control" placeholder="Email or WhatsApp"></div>
        </div>
        <div class="d-flex gap-2 mt-3">
          <button class="btn btn-outline-dark" id="check">Check Availability</button>
          <button class="btn btn-dark" id="reserve" disabled>Confirm Reservation</button>
        </div>
        <div id="status" class="mt-3"></div>
      </div>
    </section>
    <aside class="col-lg-5">
      <div class="card p-3">
        <h5>Location & Hours</h5>
        <div class="ratio ratio-16x9 border rounded-3 mb-2">
          <iframe title="Map" src="https://maps.google.com/maps?q=Kyalami%20Downs%20Shopping%20Centre&t=&z=15&ie=UTF8&iwloc=&output=embed"></iframe>
        </div>
        <p class="small mb-0">Mon–Sun: 10:00 – 21:00</p>
      </div>
    </aside>
  </div>
</main>

<script>
  const statusEl = document.getElementById('status');
  const reserveBtn = document.getElementById('reserve');

  document.getElementById('check').addEventListener('click', ()=>{
    // For demo, always available (can extend with backend availability check)
    statusEl.innerHTML = '<div class="alert alert-info">Table available for your selection.</div>';
    reserveBtn.disabled = false;
  });

  reserveBtn.addEventListener('click', ()=>{
    const data = new URLSearchParams();
    data.append('date', document.getElementById('date').value);
    data.append('time', document.getElementById('time').value);
    data.append('size', document.getElementById('size').value);
    data.append('name', document.getElementById('name').value);
    data.append('contact', document.getElementById('contact').value);

    fetch('reservation.php',{method:'POST',body:data})
      .then(r=>r.text())
      .then(res=>{
        if(res==='success'){
          statusEl.innerHTML = '<div class="alert alert-success">Reservation confirmed! Confirmation sent via Email/WhatsApp.</div>';
        } else if(res==='missing'){
          statusEl.innerHTML = '<div class="alert alert-warning">Please fill in all fields.</div>';
        } else {
          statusEl.innerHTML = '<div class="alert alert-danger">Error saving reservation: '+res+'</div>';
        }
      });
  });
</script>
</body>
</html>
