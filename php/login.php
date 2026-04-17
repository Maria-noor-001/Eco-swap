<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../login.html/login.html');
    exit;
}

$email = isset($_POST['email']) ? filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) : false;
$password = isset($_POST['password']) ? $_POST['password'] : '';

if (!$email || $password === '') {
    header('Location: ../login.html/login.html?error=1');
    exit;
}

$usersFile = __DIR__ . '/users.json';
if (!file_exists($usersFile)) {
    header('Location: ../login.html/login.html?error=2');
    exit;
}

$contents = file_get_contents($usersFile);
$users = $contents ? json_decode($contents, true) : [];
if (!is_array($users)) $users = [];

foreach ($users as $u) {
    if (isset($u['email']) && $u['email'] === $email) {
        if (isset($u['password']) && password_verify($password, $u['password'])) {
            $_SESSION['user'] = ['email' => $email];
            header('Location: ../index.html');
            exit;
        }
        header('Location: ../login.html/login.html?error=3');
        exit;
    }
}

header('Location: ../login.html/login.html?error=4');
exit;

?>
