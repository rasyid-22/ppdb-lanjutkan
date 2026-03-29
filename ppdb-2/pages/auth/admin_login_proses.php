<?php
session_start();

$email    = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if ($email === 'admin123@gmail.com' && $password === '123') {
    $_SESSION['admin'] = true;
    header('Location: ?page=dashboard');
    exit;
}

header('Location: ?page=login&error=1');
exit;
