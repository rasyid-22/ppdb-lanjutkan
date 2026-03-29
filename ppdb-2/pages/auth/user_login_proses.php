<?php
session_start(); // WAJIB

include __DIR__ . '/../../config/database.php';

$email = mysqli_real_escape_string($connect, $_POST['email']);
$pass = $_POST['password'];

$q = mysqli_query($connect,
  "SELECT * FROM users WHERE email='$email' AND role='user'"
);

if (mysqli_num_rows($q) == 0) {
  die("Akun tidak ditemukan");
}

$user = mysqli_fetch_assoc($q);

if (!password_verify($pass, $user['password'])) {
  die("Password salah");
}

// ================= LOGIN BERHASIL =================
$_SESSION['user'] = [
  'id'   => $user['id'],
  'nama' => $user['nama'],
  'email' => $user['email'],
  'role' => 'user'
];

// 🔑 REDIRECT KE PPDB PENDAFTARAN
header("Location: ../index.php?page=proses");
exit;