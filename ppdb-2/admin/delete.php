<?php
require "config/database.php";

if (!isset($_GET['nisn'])) {
  header("Location: dashboard.php");
  exit;
}

$nisn = $_GET['nisn'];

mysqli_query($connect, "DELETE FROM tb_siswa WHERE nisn='$nisn'");

header("Location: dashboard.php");
exit;
