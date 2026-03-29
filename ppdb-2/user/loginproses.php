<?php
session_start();
require "config/database.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

  $email = $_POST['email'];
  $password = $_POST['password'];

  $query = mysqli_query($connect, "SELECT * FROM users WHERE email='$email'");
  $data = mysqli_fetch_assoc($query);

  if ($data) {

    // kalau belum pakai hash
    if ($password == $data['password']) {

      $_SESSION['user'] = [
        'nama'  => $data['nama'],
        'email' => $data['email'],
        'role'  => $data['role']
      ];

      header("Location: index.php?page=dashboard-user");
      exit;

    } else {
      echo "Password salah";
    }

  } else {
    echo "Email tidak ditemukan";
  }
}
?>