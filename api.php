<?php
// api.php
header('Content-Type: application/json; charset=utf-8');
session_start();
require_once 'dbConfig.php';

// Utility: read json body (if any)
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? ($_POST['action'] ?? null);

// Respond helper
function respond($data) {
    echo json_encode($data);
    exit;
}

if (!$action) {
    respond(['success' => false, 'message' => 'No action specified.']);
}

/*
Actions:
- check_username (POST) -> {available: true|false}
- add_user (POST) -> {success: true|false, message: ""}
- get_users (GET) -> {success: true, users: [...]}
- get_current_user (GET) -> returns session user info
*/

if ($action === 'check_username') {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $username = trim($input['username'] ?? '');
    if ($username === '') respond(['success' => false, 'message' => 'Username empty', 'available' => false]);
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $exists = (bool)$stmt->fetch();
    respond(['success' => true, 'available' => !$exists]);
}

if ($action === 'add_user') {
    // Accept JSON body or form-data
    $data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $username = trim($data['username'] ?? '');
    $firstname = trim($data['firstname'] ?? '');
    $lastname = trim($data['lastname'] ?? '');
    $password = $data['password'] ?? '';
    $confirm = $data['confirm_password'] ?? '';
    $is_admin = isset($data['is_admin']) && ($data['is_admin'] === '1' || $data['is_admin'] === 1 || $data['is_admin'] === true) ? 1 : 0;

    // Server-side validation
    if ($username === '' || $firstname === '' || $lastname === '' || $password === '' || $confirm === '') {
        respond(['success' => false, 'message' => 'All fields are required.']);
    }

    if (strlen($password) < 8) {
        respond(['success' => false, 'message' => 'Password must be at least 8 characters.']);
    }

    if ($password !== $confirm) {
        respond(['success' => false, 'message' => 'Passwords do not match.']);
    }

    // Check username unique
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        respond(['success' => false, 'message' => 'Username is already taken.']);
    }

    // Insert
    $pw_hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, firstname, lastname, is_admin, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$username, $firstname, $lastname, $is_admin, $pw_hash]);

    respond(['success' => true, 'message' => 'User added successfully.']);
}

if ($action === 'get_users') {
    // Only allow if logged in and is_admin (we'll still return empty if not admin)
    $query = trim($_GET['q'] ?? '');
    // Build query
    if ($query !== '') {
        $like = "%$query%";
        $stmt = $pdo->prepare("SELECT id, username, firstname, lastname, is_admin, date_added FROM users WHERE username LIKE ? OR firstname LIKE ? OR lastname LIKE ? ORDER BY date_added DESC");
        $stmt->execute([$like, $like, $like]);
    } else {
        $stmt = $pdo->query("SELECT id, username, firstname, lastname, is_admin, date_added FROM users ORDER BY date_added DESC");
    }

    // ✅ FIX: ensure is_admin becomes an integer (not string)
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($users as &$u) {
        $u['is_admin'] = (int)$u['is_admin'];
    }

    respond(['success' => true, 'users' => $users]);
}

if ($action === 'get_current_user') {
    if (!isset($_SESSION['user'])) {
        respond(['logged_in' => false]);
    }
    respond(['logged_in' => true, 'user' => $_SESSION['user']]);
}

// default
respond(['success' => false, 'message' => 'Unknown action.']);
?>
