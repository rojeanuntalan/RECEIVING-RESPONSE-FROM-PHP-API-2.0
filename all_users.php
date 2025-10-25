<?php
// all_users.php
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
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #33818bff, #778e91ff);
      height: 100vh;
      overflow-y: auto;
      padding-top: 70px;
    }

    .navbar {
      backdrop-filter: blur(12px);
      background: rgba(255, 255, 255, 0.1) !important;
      border: none;
      border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }

    .navbar-brand {
      font-weight: 600;
      color: #fff !important;
    }

    .navbar .btn {
      color: #fff;
      border-color: rgba(255, 255, 255, 0.4);
    }

    .navbar .btn:hover {
      background-color: rgba(255, 255, 255, 0.2);
    }

    .content-card {
      backdrop-filter: blur(20px);
      background: rgba(255, 255, 255, 0.12);
      border-radius: 20px;
      box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
      border: 1px solid rgba(255, 255, 255, 0.18);
      color: #fff;
      padding: 2rem;
    }

    .table {
      color: #fff;
      border-collapse: separate;
      border-spacing: 0 10px;
    }

    .table thead {
      background: rgba(255, 255, 255, 0.15);
    }

    .table tbody tr {
      background: rgba(255, 255, 255, 0.08);
      border-radius: 10px;
    }

    .table tbody tr td {
      vertical-align: middle;
    }

    .form-control {
      border-radius: 12px;
      border: none;
      padding: 10px 15px;
    }

    .btn-primary {
      background-color: #6c63ff;
      border: none;
      border-radius: 12px;
      padding: 8px 18px;
      font-weight: 500;
      transition: 0.3s;
    }

    .btn-primary:hover {
      background-color: #5b54e0;
      transform: translateY(-2px);
    }

    /* 🌸 Modal Styling */
    .modal-content {
      border-radius: 20px;
      border: none;
      overflow: hidden;
      background: linear-gradient(145deg, #ffffff, #f4f6ff);
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.25);
      animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: scale(0.95); }
      to { opacity: 1; transform: scale(1); }
    }

    .modal-header {
      background: linear-gradient(135deg, #6c63ff, #8d8cfb);
      color: #fff;
      border-bottom: none;
      padding: 1rem 1.5rem;
    }

    .modal-title {
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    .modal-body {
      padding: 1.5rem 1.8rem;
    }

    .modal-body .form-control {
      border: 1px solid #ccc;
      transition: all 0.2s;
    }

    .modal-body .form-control:focus {
      border-color: #6c63ff;
      box-shadow: 0 0 5px rgba(108, 99, 255, 0.5);
    }

    .form-label {
      font-weight: 500;
      color: #333;
    }

    .form-check-label {
      color: #333;
      font-size: 0.95rem;
    }

    .modal-footer {
      border-top: none;
      background-color: #f9f9f9;
      padding: 1rem 1.8rem;
    }

    .btn-secondary {
      background-color: #bbb;
      border: none;
      border-radius: 12px;
      padding: 8px 18px;
      transition: 0.3s;
    }

    .btn-secondary:hover {
      background-color: #999;
    }

    #searchInput::placeholder {
      color: #aaa;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
    <a class="navbar-brand" href="index.php">UserSystem</a>
    <div class="ms-auto">
      <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container">
  <div class="content-card mt-4">
    <div class="d-flex justify-content-between mb-3 flex-wrap gap-2">
      <div class="input-group w-50">
        <input id="searchInput" type="search" class="form-control" placeholder="Search by username, first name, or last name">
        <button id="btnSearch" class="btn btn-primary">Search</button>
      </div>
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">Add User</button>
    </div>

    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>ID</th>
            <th>Username</th>
            <th>First name</th>
            <th>Last name</th>
            <th>Admin</th>
            <th>Date added</th>
          </tr>
        </thead>
        <tbody id="usersTbody">
          <!-- filled by JS -->
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="modalAddForm" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add New User</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input id="m_username" class="form-control" name="username" placeholder="Enter username" required>
          </div>
          <div class="mb-3">
            <label class="form-label">First Name</label>
            <input id="m_firstname" class="form-control" name="firstname" placeholder="Enter first name" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Last Name</label>
            <input id="m_lastname" class="form-control" name="lastname" placeholder="Enter last name" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input id="m_password" type="password" class="form-control" name="password" placeholder="Enter password" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input id="m_confirm" type="password" class="form-control" name="confirm_password" placeholder="Confirm password" required>
          </div>
          <div class="form-check mt-3">
            <input id="m_is_admin" class="form-check-input" type="checkbox" name="is_admin" value="1">
            <label class="form-check-label" for="m_is_admin">Grant admin access</label>
          </div>
      </div>
      <div class="modal-footer">
        <button id="modalAddBtn" type="submit" class="btn btn-primary">Add User</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
async function fetchUsers(q = '') {
  const url = 'api.php?action=get_users' + (q ? '&q=' + encodeURIComponent(q) : '');
  const res = await fetch(url);
  return res.json();
}

function renderUsers(users) {
  const tbody = document.getElementById('usersTbody');
  tbody.innerHTML = '';
  if (!users.length) {
    tbody.innerHTML = '<tr><td colspan="6" class="text-center py-3">No users found.</td></tr>';
    return;
  }
  users.forEach(u => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${u.id}</td>
      <td>${u.username}</td>
      <td>${u.firstname}</td>
      <td>${u.lastname}</td>
      <td>${u.is_admin ? '<span class="badge bg-success">Admin</span>' : '<span class="badge bg-secondary">User</span>'}</td>
      <td>${u.date_added}</td>
    `;
    tbody.appendChild(tr);
  });
}

async function refresh(q='') {
  const data = await fetchUsers(q);
  if (data.success) renderUsers(data.users);
  else Swal.fire('Error', data.message || 'Failed to fetch users', 'error');
}

document.getElementById('btnSearch').addEventListener('click', () => {
  const q = document.getElementById('searchInput').value.trim();
  refresh(q);
});

document.getElementById('searchInput').addEventListener('keyup', (e) => {
  if (e.key === 'Enter') document.getElementById('btnSearch').click();
});

document.getElementById('modalAddForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const username = document.getElementById('m_username').value.trim();
  const firstname = document.getElementById('m_firstname').value.trim();
  const lastname = document.getElementById('m_lastname').value.trim();
  const password = document.getElementById('m_password').value;
  const confirm = document.getElementById('m_confirm').value;
  const is_admin = document.getElementById('m_is_admin').checked ? 1 : 0;

  if (!username || !firstname || !lastname || !password || !confirm) {
    Swal.fire('Empty field', 'All fields are required.', 'warning');
    return;
  }
  if (password.length < 8) {
    Swal.fire('Weak password', 'Password must be at least 8 characters.', 'warning');
    return;
  }
  if (password !== confirm) {
    Swal.fire('Password mismatch', 'Password and confirm password do not match.', 'warning');
    return;
  }

  const chk = await fetch('api.php?action=check_username', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ username })
  }).then(r => r.json());

  if (!chk.success) {
    Swal.fire('Error', chk.message || 'Username check failed', 'error');
    return;
  }
  if (!chk.available) {
    Swal.fire('Taken', 'Username is already taken.', 'error');
    return;
  }

  const add = await fetch('api.php?action=add_user', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ username, firstname, lastname, password, confirm_password: confirm, is_admin })
  }).then(r => r.json());

  if (add.success) {
    Swal.fire('Success', add.message, 'success');
    const modalEl = document.getElementById('addUserModal');
    const modal = bootstrap.Modal.getInstance(modalEl);
    modal.hide();
    document.getElementById('modalAddForm').reset();
    refresh();
  } else {
    Swal.fire('Error', add.message || 'Failed to add user', 'error');
  }
});

refresh();
</script>
</body>
</html>
