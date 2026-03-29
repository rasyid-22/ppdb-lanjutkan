<?php
require "config/database.php";

$nisn = $_GET['nisn'];
$aksi = $_GET['aksi'];

if ($aksi=='lulus') {
  $stmt = mysqli_prepare($connect, "UPDATE tb_siswa SET status='Lulus' WHERE nisn=?");
  mysqli_stmt_bind_param($stmt, "s", $nisn);
  mysqli_stmt_execute($stmt);
  mysqli_stmt_close($stmt);
}

if ($aksi=='tolak') {
  $stmt = mysqli_prepare($connect, "UPDATE tb_siswa SET status='Ditolak' WHERE nisn=?");
  mysqli_stmt_bind_param($stmt, "s", $nisn);
  mysqli_stmt_execute($stmt);
  mysqli_stmt_close($stmt);
}

if ($aksi=='hapus') {
  $stmt = mysqli_prepare($connect, "DELETE FROM tb_siswa WHERE nisn=?");
  mysqli_stmt_bind_param($stmt, "s", $nisn);
  mysqli_stmt_execute($stmt);
  mysqli_stmt_close($stmt);
}

header("Location: ?page=dashboard");
