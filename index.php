<?php
// index.php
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
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #33818bff, #778e91ff);
      height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .navbar {
      backdrop-filter: blur(15px);
      background: rgba(255, 255, 255, 0.15) !important;
      border: none;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .navbar-brand {
      color: #fff !important;
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    .navbar .btn {
      border-radius: 12px;
      font-weight: 500;
      color: #fff;
      border-color: rgba(255, 255, 255, 0.5);
    }

    .navbar .btn:hover {
      background: rgba(255, 255, 255, 0.2);
    }

    .container {
      flex-grow: 1;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .card {
      backdrop-filter: blur(25px);
      background: rgba(255, 255, 255, 0.15);
      border-radius: 20px;
      border: 1px solid rgba(255, 255, 255, 0.2);
      color: #fff;
      width: 100%;
      max-width: 500px;
      text-align: center;
      padding: 2rem;
      box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
    }

    .card h3 {
      font-weight: 600;
      margin-bottom: 0.5rem;
    }

    .card p {
      font-size: 1rem;
      margin: 0.3rem 0;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
    <a class="navbar-brand" href="#">UserSystem</a>
    <div class="ms-auto">
      <a href="all_users.php" class="btn btn-outline-light btn-sm <?php if(!$user['is_admin']) echo 'disabled'; ?>">All Users</a>
      <a href="logout.php" class="btn btn-outline-light btn-sm ms-2">Logout</a>
    </div>
  </div>
</nav>

<div class="container">
  <div class="card">
    <h3>Hello there, <?=htmlspecialchars($user['username'])?></h3>
    <p>Welcome back, <strong><?=htmlspecialchars($user['firstname'] . ' ' . $user['lastname'])?></strong>.</p>
    <p><strong>Admin:</strong> <?= $user['is_admin'] ? 'Yes' : 'No' ?></p>
  </div>
</div>

</body>
</html>
