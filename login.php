<?php
// login.php
session_start();
if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
require_once 'dbConfig.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "Both fields are required.";
    } else {
        $stmt = $pdo->prepare("SELECT id, username, firstname, lastname, is_admin, password FROM users WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $u = $stmt->fetch();
        if ($u && password_verify($password, $u['password'])) {
            $_SESSION['user'] = [
                'id' => $u['id'],
                'username' => $u['username'],
                'firstname' => $u['firstname'],
                'lastname' => $u['lastname'],
                'is_admin' => (int)$u['is_admin']
            ];
            header('Location: index.php');
            exit;
        } else {
            $error = "Invalid username or password.";
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Login</title>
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
    }



    .login-card {
      backdrop-filter: blur(20px);
      background: rgba(255, 255, 255, 0.15);
      border-radius: 20px;
      box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
      border: 1px solid rgba(255, 255, 255, 0.18);
      color: #fff;
      width: 100%;
      max-width: 420px;
      padding: 2.5rem;
    }

    .login-card h4 {
      text-align: center;
      margin-bottom: 1.5rem;
      font-weight: 600;
    }

    .form-control {
      border-radius: 12px;
      padding: 10px 15px;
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

    label {
      font-weight: 500;
    }
  </style>
</head>
<body>

  <?php if (!empty($error)): ?>
    <script>
      Swal.fire({
        icon: 'error',
        title: 'Login Failed',
        text: '<?= htmlspecialchars($error) ?>',
        confirmButtonColor: '#6c63ff'
      });
    </script>
  <?php endif; ?>

  <div class="login-card">
    <h4>Welcome Back!</h4>
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input name="username" type="text" class="form-control" placeholder="Enter your username" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input name="password" type="password" class="form-control" placeholder="Enter your password" required>
      </div>
      <button class="btn btn-primary" type="submit">Login</button>
      <a class="btn-link" href="register.php">Create an account</a>
    </form>
  </div>

</body>
</html>
