<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
if (!$_SESSION['user']['is_admin']) {
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>All Users</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/core-js-bundle@3.32.1/minified.js"></script>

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

    .btn-outline-secondary, .btn-primary {
      border-radius: 8px;
      border-width: 1.5px;
      font-weight: 500;
      letter-spacing: 0.3px;
    }

    .btn-outline-secondary {
      border-color: #222;
      color: #222;
    }

    .btn-outline-secondary:hover {
      background-color: #111;
      color: #fff;
    }

    .btn-primary {
      background-color: #111;
      border-color: #111;
    }

    .btn-primary:hover {
      background-color: #000;
      border-color: #000;
    }

    .container {
      max-width: 900px;
    }

    .table {
      background-color: #fff;
      border-radius: 14px;
      overflow: hidden;
      box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    }

    .table thead {
      background-color: #f0f0f0;
      font-weight: 600;
    }

    .table td, .table th {
      vertical-align: middle;
      color: #333;
    }

    .form-control {
      border-radius: 10px;
      border: 1.5px solid #ddd;
    }

    .form-control:focus {
      box-shadow: none;
      border-color: #111;
    }

    .modal-content {
      border-radius: 14px;
      border: none;
      box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    }

    .modal-header {
      border-bottom: none;
    }

    .modal-footer {
      border-top: none;
    }

    .footer {
      text-align: center;
      margin-top: 3rem;
      color: #888;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand">Admin - All Users</a>
    <div class="d-flex gap-2">
      <a href="index.php" class="btn btn-outline-secondary btn-sm">Back</a>
      <button id="openAdd" class="btn btn-primary btn-sm">Add User</button>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <div class="mb-3">
    <input id="searchInput" class="form-control" placeholder="Search users by username, first or last name...">
  </div>

  <div class="table-responsive">
    <table class="table table-striped align-middle" id="usersTable">
      <thead>
        <tr>
          <th>Username</th>
          <th>First name</th>
          <th>Last name</th>
          <th>Admin</th>
          <th>Date Added</th>
        </tr>
      </thead>
      <tbody id="usersBody"></tbody>
    </table>
  </div>

  <div class="footer">© <?php echo date("Y"); ?></div>
</div>

<div class="modal fade" id="addUserModal" tabindex="-1">
  <div class="modal-dialog">
    <form id="addUserForm" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2">
          <label>Username</label>
          <input name="username" id="modal_username" class="form-control">
        </div>
        <div class="mb-2">
          <label>First name</label>
          <input name="firstname" id="modal_firstname" class="form-control">
        </div>
        <div class="mb-2">
          <label>Last name</label>
          <input name="lastname" id="modal_lastname" class="form-control">
        </div>
        <div class="mb-2">
          <label>Password</label>
          <input name="password" id="modal_password" type="password" class="form-control">
        </div>
        <div class="mb-2">
          <label>Confirm password</label>
          <input name="confirm_password" id="modal_confirm_password" type="password" class="form-control">
        </div>
        <div class="form-check mt-2">
          <input class="form-check-input" type="checkbox" value="1" id="modal_is_admin" name="is_admin">
          <label class="form-check-label" for="modal_is_admin">Is Admin</label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Add User</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const addModalEl = document.getElementById('addUserModal');
const addModal = new bootstrap.Modal(addModalEl);

document.getElementById('openAdd').addEventListener('click', () => {
  addModal.show();
});

async function loadAllUsers() {
  const res = await fetch('api.php?action=get_all_users', {credentials: 'include'});
  if (!res.ok) {
    const j = await res.json().catch(()=>({}));
    if (res.status === 403) {
      Swal.fire('Unauthorized', 'Redirecting...', 'error').then(()=> window.location = 'index.php');
      return;
    }
  }
  const data = await res.json();
  if (data.status === 'success') {
    renderTable(data.users);
  } else {
    Swal.fire('Error', data.message || 'Could not load users', 'error');
  }
}

function renderTable(users) {
  const tbody = document.getElementById('usersBody');
  tbody.innerHTML = '';
  if (!users.length) {
    tbody.innerHTML = '<tr><td colspan="5" class="text-center">No users found.</td></tr>';
    return;
  }

  for (const u of users) {
    const isAdmin = (u.is_admin === true) || (u.is_admin === 1) || (u.is_admin === '1');

    const tr = document.createElement('tr');
    tr.innerHTML = `<td>${escapeHtml(u.username)}</td>
                    <td>${escapeHtml(u.firstname)}</td>
                    <td>${escapeHtml(u.lastname)}</td>
                    <td>${isAdmin ? 'Yes' : 'No'}</td>
                    <td>${escapeHtml(u.date_added)}</td>`;
    tbody.appendChild(tr);
  }
}

function escapeHtml(s){ return String(s||'').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); }

document.getElementById('searchInput').addEventListener('input', debounce(async function(e){
  const q = e.target.value.trim();
  try {
    const resp = await fetch('api.php?action=search_users&q=' + encodeURIComponent(q), {credentials: 'include'});
    if (resp.status === 403) {
      Swal.fire('Unauthorized','Redirecting...','error').then(()=> window.location = 'index.php');
      return;
    }
    const j = await resp.json();
    if (j.status === 'success') renderTable(j.users);
    else renderTable([]);
  } catch (err) {
    console.error(err);
  }
}, 300));

function debounce(fn, ms){ let t; return (...args)=>{ clearTimeout(t); t=setTimeout(()=>fn(...args), ms); }; }

document.getElementById('addUserForm').addEventListener('submit', async function(e){
  e.preventDefault();
  const f = new FormData(this);

  const username = f.get('username').trim();
  const pwd = f.get('password') || '';
  const confirm = f.get('confirm_password') || '';

  if (!username || !f.get('firstname') || !f.get('lastname') || !pwd || !confirm) {
    Swal.fire('Empty field', 'Please fill all fields', 'warning');
    return;
  }
  if (pwd.length < 8) {
    Swal.fire('Weak password', 'Password must be at least 8 characters', 'warning');
    return;
  }
  if (pwd !== confirm) {
    Swal.fire('Password mismatch', 'Password and confirm password do not match', 'error');
    return;
  }

  f.append('action', 'add_user');
  try {
    const resp = await fetch('api.php?action=add_user', {
      method: 'POST',
      credentials: 'include',
      body: f
    });
    const j = await resp.json();
    if (j.status === 'success') {
      Swal.fire('Added', 'User added successfully', 'success');
      addModal.hide();
      loadAllUsers();
      this.reset();
    } else {
      Swal.fire('Error', j.message || 'Failed to add user', 'error');
    }
  } catch (err) {
    Swal.fire('Error', 'Network or server error', 'error');
  }
});

loadAllUsers();
</script>
</body>
</html>