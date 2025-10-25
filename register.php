<?php
// register.php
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
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #33818bff, #778e91ff);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0;
    }

    .register-card {
      backdrop-filter: blur(20px);
      background: rgba(255, 255, 255, 0.15);
      border-radius: 20px;
      box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
      border: 1px solid rgba(255, 255, 255, 0.18);
      color: #fff;
      width: 100%;
      max-width: 480px;
      padding: 2.5rem;
    }

    .register-card h4 {
      text-align: center;
      margin-bottom: 1.8rem;
      font-weight: 600;
    }

    label {
      font-weight: 500;
      color: #fff;
    }

    .form-control {
      border-radius: 12px;
      padding: 10px 15px;
      background-color: rgba(255, 255, 255, 0.9);
      color: #000;
      border: none;
    }

    .form-control:focus {
      outline: none;
      box-shadow: 0 0 0 3px rgba(108, 99, 255, 0.4);
    }

    ::placeholder {
      color: #777 !important;
      opacity: 1;
    }

    .btn-primary {
      background-color: #6c63ff;
      border: none;
      width: 100%;
      border-radius: 12px;
      padding: 10px;
      font-weight: 500;
      transition: 0.3s;
    }

    .btn-primary:hover {
      background-color: #5b54e0;
      transform: translateY(-2px);
    }

    .btn-link {
      display: block;
      text-align: center;
      margin-top: 10px;
      color: #fff;
      text-decoration: underline;
      font-size: 0.9rem;
    }

    .form-check-label {
      color: #fff;
    }
  </style>
</head>
<body>

  <div class="register-card">
    <h4>Create an Account</h4>
    <form id="registerForm" novalidate>
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input id="username" type="text" class="form-control" name="username" placeholder="Enter username" required>
      </div>
      <div class="mb-3">
        <label class="form-label">First name</label>
        <input id="firstname" type="text" class="form-control" name="firstname" placeholder="Enter first name" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Last name</label>
        <input id="lastname" type="text" class="form-control" name="lastname" placeholder="Enter last name" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input id="password" type="password" class="form-control" name="password" placeholder="Enter password" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Confirm password</label>
        <input id="confirm_password" type="password" class="form-control" name="confirm_password" placeholder="Confirm password" required>
      </div>
      <div class="mb-3 form-check">
        <input id="is_admin" class="form-check-input" type="checkbox" name="is_admin" value="1">
        <label class="form-check-label" for="is_admin">Is Admin</label>
      </div>
      <button id="btnRegister" type="submit" class="btn btn-primary">Register</button>
      <a class="btn-link" href="login.php">Already have an account? Login</a>
    </form>
  </div>

  <script>
    async function checkUsernameAvailable(username) {
      const res = await fetch('api.php?action=check_username', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ username })
      });
      return res.json();
    }

    document.getElementById('registerForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const username = document.getElementById('username').value.trim();
      const firstname = document.getElementById('firstname').value.trim();
      const lastname  = document.getElementById('lastname').value.trim();
      const password  = document.getElementById('password').value;
      const confirm   = document.getElementById('confirm_password').value;
      const is_admin  = document.getElementById('is_admin').checked ? 1 : 0;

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

      const chk = await checkUsernameAvailable(username);
      if (!chk.success) {
        Swal.fire('Error', chk.message || 'Unable to check username.', 'error');
        return;
      }
      if (!chk.available) {
        Swal.fire('Taken', 'Username is already taken.', 'error');
        return;
      }

      const addRes = await fetch('api.php?action=add_user', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ username, firstname, lastname, password, confirm_password: confirm, is_admin })
      });
      const addData = await addRes.json();
      if (addData.success) {
        Swal.fire('Success', addData.message, 'success').then(() => {
          window.location.href = 'login.php';
        });
      } else {
        Swal.fire('Error', addData.message || 'Unable to register.', 'error');
      }
    });
  </script>

</body>
</html>
