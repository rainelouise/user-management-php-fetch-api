<?php
session_start();
if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Login</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/core-js-bundle@3.32.1/minified.js"></script>

  <style>
    body {
      background-color: #f7f7f7;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: "Inter", "Poppins", sans-serif;
      color: #222;
    }

    .card {
      border: none;
      border-radius: 14px;
      background: #fff;
      box-shadow: 0 4px 16px rgba(0,0,0,0.06);
      transition: 0.2s ease;
    }

    .card:hover {
      box-shadow: 0 6px 22px rgba(0,0,0,0.08);
    }

    .login-header {
      font-weight: 600;
      text-align: center;
      margin-bottom: 1.5rem;
      color: #111;
    }

    .form-control {
      border-radius: 8px;
      border: 1px solid #ccc;
      padding: 10px 12px;
      background-color: #fafafa;
      transition: border 0.2s ease;
    }

    .form-control:focus {
      border-color: #000;
      box-shadow: none;
      background-color: #fff;
    }

    .btn-primary {
      background-color: #111;
      border: none;
      border-radius: 8px;
      font-weight: 500;
      letter-spacing: 0.3px;
      transition: all 0.2s ease;
    }

    .btn-primary:hover {
      background-color: #000;
      transform: translateY(-1px);
    }

    .btn-link {
      color: #555;
      text-decoration: none;
      font-size: 0.9rem;
    }

    .btn-link:hover {
      color: #000;
      text-decoration: underline;
    }

    .small-text {
      text-align: center;
      margin-top: 1rem;
      font-size: 0.9rem;
      color: #666;
    }

    .container {
      max-width: 400px;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="card p-4">
      <h4 class="login-header">Login</h4>
      <form id="loginForm">
        <div class="mb-3">
          <label class="form-label fw-semibold">Username</label>
          <input id="username" name="username" class="form-control" placeholder="Enter your username" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Password</label>
          <input id="password" name="password" type="password" class="form-control" placeholder="Enter your password" required>
        </div>
        <button class="btn btn-primary w-100 mb-2" type="submit">Login</button>
        <div class="small-text">
          Don’t have an account?
          <a href="register.php" class="btn-link">Register here</a>
        </div>
      </form>
    </div>
  </div>

<script>
document.getElementById('loginForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const f = new FormData(e.target);
  f.append('action', 'login');
  try {
    const res = await fetch('api.php?action=login', {
      method: 'POST',
      body: f,
      credentials: 'include'
    });
    const j = await res.json();
    if (j.status === 'success') {
      Swal.fire({
        title: 'Welcome',
        text: 'Login successful!',
        icon: 'success',
        confirmButtonColor: '#111',
        timer: 1500,
        showConfirmButton: false
      }).then(() => {
        window.location = 'index.php';
      });
    } else {
      Swal.fire({
        title: 'Login Failed',
        text: j.message || 'Invalid credentials',
        icon: 'error',
        confirmButtonColor: '#111'
      });
    }
  } catch (err) {
    Swal.fire('Error', 'Network error', 'error');
  }
});
</script>
</body>
</html>