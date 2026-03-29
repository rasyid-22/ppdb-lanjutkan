<?php
require "config/database.php";

if (!isset($_GET['nisn'], $_GET['status'])) {
  header("Location: dashboard.php");
  exit;
}

$nisn   = $_GET['nisn'];
$status = $_GET['status'];

// validasi status
$allowed = ['Lulus', 'Tidak Lulus'];
if (in_array($status, $allowed)) {
  mysqli_query($connect, "
    UPDATE tb_siswa 
    SET status='$status' 
    WHERE nisn='$nisn'
  ");
}

header("Location: dashboard.php");
exit;
