<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
$user = $_SESSION['user'];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Welcome</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    body {
      background-color: #f7f7f7;
      color: #222;
      font-family: "Inter", "Poppins", sans-serif;
      min-height: 100vh;
    }

    .navbar {
      background-color: #fff !important;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }

    .navbar-brand {
      font-weight: 600;
      color: #111 !important;
      letter-spacing: 0.5px;
    }

    .btn-outline-primary, .btn-outline-danger {
      border-radius: 8px;
      border-width: 1.5px;
      font-weight: 500;
      letter-spacing: 0.3px;
    }

    .btn-outline-primary {
      border-color: #222;
      color: #222;
    }

    .btn-outline-primary:hover {
      background-color: #111;
      color: #fff;
    }

    .btn-outline-danger {
      border-color: #666;
      color: #666;
    }

    .btn-outline-danger:hover {
      background-color: #111;
      color: #fff;
      border-color: #111;
    }

    .container {
      max-width: 700px;
    }

    .card {
      border: none;
      border-radius: 14px;
      background: #fff;
      box-shadow: 0 4px 16px rgba(0,0,0,0.06);
      margin-top: 6rem;
      padding: 2rem;
    }

    .card h2 {
      font-weight: 600;
      color: #111;
    }

    .card p {
      color: #555;
      margin-bottom: 0.6rem;
    }

    .footer {
      text-align: center;
      margin-top: 4rem;
      color: #888;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand">User System</a>
    <div class="d-flex gap-2">
      <a href="all_users.php" class="btn btn-outline-primary btn-sm">All Users</a>
      <button id="logoutBtn" class="btn btn-outline-danger btn-sm">Logout</button>
    </div>
  </div>
</nav>

<div class="container">
  <div class="card">
    <h2>Hello there, <?php echo htmlspecialchars($user['username']); ?>!</h2>
    <p>Welcome back, <?php echo htmlspecialchars($user['firstname'].' '.$user['lastname']); ?>.</p>
    <p><strong>Admin:</strong> <?php echo $user['is_admin'] ? 'Yes' : 'No'; ?></p>
  </div>
  <div class="footer">© <?php echo date("Y"); ?></div>
</div>

<script>
document.getElementById('logoutBtn').addEventListener('click', async () => {
  try {
    const res = await fetch('api.php?action=logout', {credentials: 'include'});
    const j = await res.json();
    if (j.status === 'success') {
      Swal.fire({
        title: 'Logged out',
        text: 'You have been successfully logged out.',
        icon: 'success',
        confirmButtonColor: '#111',
        timer: 1300,
        showConfirmButton: false
      }).then(() => {
        window.location = 'login.php';
      });
    }
  } catch(e) {
    Swal.fire('Error', 'Network error', 'error');
  }
});
</script>
</body>
</html>