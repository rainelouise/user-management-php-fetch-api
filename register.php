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
  <title>Register</title>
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

    .container {
      max-width: 700px;
    }

    .card {
      border: none;
      border-radius: 14px;
      background: #fff;
      box-shadow: 0 4px 16px rgba(0,0,0,0.06);
      margin-top: 4rem;
      padding: 2rem 2.5rem;
    }

    h3.card-title {
      font-weight: 600;
      color: #111;
    }

    .form-label {
      font-weight: 500;
      color: #333;
    }

    .form-control {
      border-radius: 8px;
      border-color: #ccc;
      padding: 10px 12px;
    }

    .form-control:focus {
      border-color: #111;
      box-shadow: none;
    }

    .btn-primary {
      background-color: #111;
      border: none;
      border-radius: 8px;
      padding: 10px 20px;
      letter-spacing: 0.3px;
    }

    .btn-primary:hover {
      background-color: #222;
    }

    .btn-link {
      color: #555;
      text-decoration: none;
    }

    .btn-link:hover {
      color: #000;
      text-decoration: underline;
    }

    .form-check-label {
      color: #444;
      font-size: 0.9rem;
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
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-10 col-lg-8">
        <div class="card">
          <h3 class="card-title mb-4 text-center">Create an Account</h3>
          <form id="registerForm">
            <div class="mb-3">
              <label class="form-label">Username</label>
              <input name="username" id="username" class="form-control">
            </div>
            <div class="mb-3">
              <label class="form-label">First Name</label>
              <input name="firstname" id="firstname" class="form-control">
            </div>
            <div class="mb-3">
              <label class="form-label">Last Name</label>
              <input name="lastname" id="lastname" class="form-control">
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input name="password" id="password" type="password" class="form-control">
            </div>
            <div class="mb-3">
              <label class="form-label">Confirm Password</label>
              <input name="confirm_password" id="confirm_password" type="password" class="form-control">
            </div>
            <div class="mb-3 form-check">
              <input type="checkbox" class="form-check-input" id="is_admin" name="is_admin" value="1">
              <label class="form-check-label" for="is_admin">Register as admin (optional)</label>
            </div>
            <div class="d-flex align-items-center justify-content-between">
              <button type="submit" class="btn btn-primary">Register</button>
              <a href="login.php" class="btn btn-link">Already have an account?</a>
            </div>
          </form>
        </div>
        <div class="footer">© <?php echo date("Y"); ?></div>
      </div>
    </div>
  </div>

<script>
document.getElementById('registerForm').addEventListener('submit', async function(e){
  e.preventDefault();
  const f = new FormData(this);

  const username = f.get('username').trim();
  const firstname = f.get('firstname').trim();
  const lastname = f.get('lastname').trim();
  const password = f.get('password') || '';
  const confirm = f.get('confirm_password') || '';

  if (!username || !firstname || !lastname || !password || !confirm) {
    Swal.fire({
      title: 'Empty Fields',
      text: 'Please fill in all the required fields.',
      icon: 'warning',
      confirmButtonColor: '#111'
    });
    return;
  }

  if (password.length < 8) {
    Swal.fire({
      title: 'Weak Password',
      text: 'Password must be at least 8 characters long.',
      icon: 'warning',
      confirmButtonColor: '#111'
    });
    return;
  }

  if (password !== confirm) {
    Swal.fire({
      title: 'Password Mismatch',
      text: 'Password and Confirm Password do not match.',
      icon: 'error',
      confirmButtonColor: '#111'
    });
    return;
  }

  f.append('action', 'register');
  try {
    const resp = await fetch('api.php?action=register', {
      method: 'POST',
      body: f,
      credentials: 'include'
    });
    const result = await resp.json();

    if (result.status === 'success') {
      Swal.fire({
        title: 'Registered Successfully!',
        text: 'Redirecting to login page...',
        icon: 'success',
        confirmButtonColor: '#111'
      }).then(()=> window.location = 'login.php');
    } else {
      Swal.fire({
        title: 'Error',
        text: result.message || 'Registration failed.',
        icon: 'error',
        confirmButtonColor: '#111'
      });
    }
  } catch (err) {
    Swal.fire({
      title: 'Server Error',
      text: 'Network or server issue occurred.',
      icon: 'error',
      confirmButtonColor: '#111'
    });
  }
});
</script>
</body>
</html>