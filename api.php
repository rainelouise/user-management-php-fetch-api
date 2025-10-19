<?php
header('Content-Type: application/json; charset=utf-8');
session_start();
require_once 'db.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_REQUEST['action'] ?? null;

function json($data) {
    echo json_encode($data);
    exit;
}

if (!$action) {
    json(['status' => 'error', 'message' => 'No action specified']);
}

function getUserByUsername($pdo, $username) {
    $stmt = $pdo->prepare("SELECT id, username, firstname, lastname, is_admin, date_added, password FROM users WHERE username = :u LIMIT 1");
    $stmt->execute([':u' => $username]);
    return $stmt->fetch();
}

if ($action === 'register') {
    $username = trim($_POST['username'] ?? '');
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $is_admin = (isset($_POST['is_admin']) && $_POST['is_admin'] === '1') ? 1 : 0;

    if ($username === '' || $firstname === '' || $lastname === '' || $password === '' || $confirm === '') {
        json(['status'=>'error','message'=>'Please fill all fields.']);
    }
    if (strlen($password) < 8) {
        json(['status'=>'error','message'=>'Password must be at least 8 characters.']);
    }
    if ($password !== $confirm) {
        json(['status'=>'error','message'=>'Passwords do not match.']);
    }
    if (getUserByUsername($pdo, $username)) {
        json(['status'=>'error','message'=>'Username already taken']);
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, firstname, lastname, is_admin, password) VALUES (:u, :f, :l, :a, :p)");
    try {
        $stmt->execute([
            ':u' => $username,
            ':f' => $firstname,
            ':l' => $lastname,
            ':a' => $is_admin,
            ':p' => $hash
        ]);
        json(['status'=>'success','message'=>'User registered']);
    } catch (Exception $e) {
        json(['status'=>'error','message'=>'DB error: '.$e->getMessage()]);
    }
}

if ($action === 'login') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        json(['status'=>'error','message'=>'Please fill in username and password.']);
    }

    $user = getUserByUsername($pdo, $username);
    if (!$user) json(['status'=>'error','message'=>'Invalid username or password.']);

    if (password_verify($password, $user['password'])) {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'firstname' => $user['firstname'],
            'lastname' => $user['lastname'],
            'is_admin' => (bool)$user['is_admin']
        ];
        json(['status'=>'success','message'=>'Logged in', 'user' => $_SESSION['user']]);
    } else {
        json(['status'=>'error','message'=>'Invalid username or password.']);
    }
}

if ($action === 'logout') {
    session_destroy();
    json(['status'=>'success','message'=>'Logged out']);
}

if ($action === 'current_user') {
    if (isset($_SESSION['user'])) {
        json(['status'=>'success','user' => $_SESSION['user']]);
    }
    json(['status'=>'error','message'=>'No user logged in']);
}

if ($action === 'get_all_users') {
    if (!isset($_SESSION['user']) || !$_SESSION['user']['is_admin']) {
        http_response_code(403);
        json(['status'=>'error','message'=>'Unauthorized']);
    }
    $stmt = $pdo->query("SELECT id, username, firstname, lastname, is_admin, date_added FROM users ORDER BY date_added DESC");
    $rows = $stmt->fetchAll();
    json(['status'=>'success','users' => $rows]);
}

if ($action === 'search_users') {
    if (!isset($_SESSION['user'])) {
        http_response_code(403);
        json(['status'=>'error','message'=>'Unauthorized']);
    }
    $q = trim($_GET['q'] ?? '');
    $sql = "SELECT id, username, firstname, lastname, is_admin, date_added FROM users WHERE username LIKE :q OR firstname LIKE :q OR lastname LIKE :q ORDER BY username LIMIT 50";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':q' => "%{$q}%"]);
    $rows = $stmt->fetchAll();
    json(['status'=>'success','users' => $rows]);
}

if ($action === 'add_user') {
    if (!isset($_SESSION['user']) || !$_SESSION['user']['is_admin']) {
        http_response_code(403);
        json(['status'=>'error','message'=>'Unauthorized']);
    }
    $username = trim($_POST['username'] ?? '');
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $is_admin = (!empty($_POST['is_admin']) && $_POST['is_admin'] == '1') ? 1 : 0;


    if ($username === '' || $firstname === '' || $lastname === '' || $password === '' || $confirm === '') {
        json(['status'=>'error','message'=>'Please fill all fields.']);
    }
    if (strlen($password) < 8) {
        json(['status'=>'error','message'=>'Password must be at least 8 characters.']);
    }
    if ($password !== $confirm) {
        json(['status'=>'error','message'=>'Passwords do not match.']);
    }
    if (getUserByUsername($pdo, $username)) {
        json(['status'=>'error','message'=>'Username already taken']);
    }
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, firstname, lastname, is_admin, password) VALUES (:u, :f, :l, :a, :p)");
    try {
        $stmt->execute([
            ':u' => $username,
            ':f' => $firstname,
            ':l' => $lastname,
            ':a' => $is_admin,
            ':p' => $hash
        ]);
        json(['status'=>'success','message'=>'User added']);
    } catch (Exception $e) {
        json(['status'=>'error','message'=>'DB error: '.$e->getMessage()]);
    }
}

json(['status'=>'error','message'=>'Unknown action']);