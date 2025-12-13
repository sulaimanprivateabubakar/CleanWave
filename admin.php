<?php
session_start();
require 'config.php';

// --- LOGIN HANDLER ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['admin'] = $user['username'];
        header("Location: admin.php");
        exit;
    } else {
        $error = "Invalid username or password";
    }
}

// --- LOGOUT ---
if(isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header("Location: admin.php");
    exit;
}

// --- AJAX: Get Bookings ---
if(isset($_GET['action']) && $_GET['action'] === 'get_bookings') {
    if(!isset($_SESSION['admin'])) exit;
    $stmt = $pdo->query("SELECT * FROM bookings ORDER BY created_at DESC");
    echo json_encode($stmt->fetchAll());
    exit;
}

// --- AJAX: Update Payment Status ---
if(isset($_GET['action']) && $_GET['action'] === 'update_payment') {
    if(!isset($_SESSION['admin'])) exit;
    $id = $_POST['id'];
    $is_paid = $_POST['is_paid'];
    $stmt = $pdo->prepare("UPDATE bookings SET is_paid = ? WHERE id = ?");
    echo $stmt->execute([$is_paid, $id]) ? 'success' : 'error';
    exit;
}

?>

<?php if(!isset($_SESSION['admin'])): ?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Login - CleanWave</title>
  <style>
    body{font-family:sans-serif;display:flex;justify-content:center;align-items:center;height:100vh;background:#f0f0f0;}
    form{background:#fff;padding:40px;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,0.1);}
    input{margin:10px 0;padding:10px;width:100%;border-radius:6px;border:1px solid #ccc;}
    button{padding:10px;width:100%;background:#0bbcd6;color:#fff;border:none;border-radius:6px;cursor:pointer;}
    .error{color:red;}
  </style>
</head>
<body>
  <form method="post">
    <h2>Admin Login</h2>
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Login</button>
    <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
  </form>
</body>
</html>
<?php else: ?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard - CleanWave</title>
  <style>
    body{font-family:sans-serif;padding:20px;background:#f5f5f5;}
    table{width:100%;border-collapse:collapse;margin-top:20px;}
    th, td{border:1px solid #ccc;padding:10px;text-align:left;}
    th{background:#0bbcd6;color:#fff;}
    .paid{background:#d4edda;}
    .unpaid{background:#f8d7da;}
    button.paybtn{padding:5px 10px;background:#22c55e;color:#fff;border:none;border-radius:4px;cursor:pointer;}
    button.unpaybtn{padding:5px 10px;background:#f43f5e;color:#fff;border:none;border-radius:4px;cursor:pointer;}
    .logout{margin-top:20px;display:inline-block;background:#0bbcd6;color:#fff;padding:8px 15px;text-decoration:none;border-radius:6px;}
  </style>
</head>
<body>

<h1>Admin Dashboard</h1>
<a href="admin.php?action=logout" class="logout">Logout</a>

<h2>Bookings</h2>
<table id="bookingsTable">
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Service</th>
    <th>Date</th>
    <th>Message</th>
    <th>Paid?</th>
    <th>Action</th>
  </tr>
</table>

<script>
async function loadBookings(){
  const res = await fetch('admin.php?action=get_bookings');
  const bookings = await res.json();
  const table = document.getElementById('bookingsTable');
  
  // Clear existing rows except header
  table.innerHTML = `
    <tr>
      <th>ID</th><th>Name</th><th>Email</th><th>Service</th><th>Date</th><th>Message</th><th>Paid?</th><th>Action</th>
    </tr>
  `;

  bookings.forEach(b=>{
    const row = table.insertRow();
    row.className = b.is_paid==1?'paid':'unpaid';
    row.innerHTML = `
      <td>${b.id}</td>
      <td>${b.full_name}</td>
      <td>${b.email}</td>
      <td>${b.service}</td>
      <td>${b.booking_date}</td>
      <td>${b.message}</td>
      <td>${b.is_paid==1?'Yes':'No'}</td>
      <td>
        <button onclick="togglePayment(${b.id},${b.is_paid})" class="${b.is_paid==1?'unpaybtn':'paybtn'}">
          ${b.is_paid==1?'Mark Unpaid':'Mark Paid'}
        </button>
      </td>
    `;
  });
}

async function togglePayment(id,current){
  const formData = new FormData();
  formData.append('id', id);
  formData.append('is_paid', current==1?0:1);

  const res = await fetch('admin.php?action=update_payment',{
    method:'POST',
    body: formData
  });

  const result = await res.text();
  if(result==='success'){
    loadBookings();
  }else{
    alert('Failed to update status');
  }
}

window.onload = loadBookings;
</script>

</body>
</html>
<?php endif; ?>
