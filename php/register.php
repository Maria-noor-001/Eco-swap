<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../auth/register.html');
    exit;
}

$email = isset($_POST['email']) ? filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) : false;
$password = isset($_POST['password']) ? $_POST['password'] : '';
$confirm = isset($_POST['confirm']) ? $_POST['confirm'] : '';

if (!$email || strlen($password) < 6 || $password !== $confirm) {
    header('Location: ../auth/register.html?error=1');
    exit;
}

$usersFile = __DIR__ . '/users.json';
$users = [];
if (file_exists($usersFile)) {
    $contents = file_get_contents($usersFile);
    $users = $contents ? json_decode($contents, true) : [];
    if (!is_array($users)) $users = [];
}

foreach ($users as $u) {
    if (isset($u['email']) && $u['email'] === $email) {
        header('Location: ../auth/register.html?error=2');
        exit;
    }
}

$users[] = [
    'email' => $email,
    'password' => password_hash($password, PASSWORD_DEFAULT),
    'created' => time()
];

file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX);

header('Location: ../login.html/login.html?registered=1');
exit;

?>
