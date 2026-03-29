<?php
require "config/database.php";

if (!isset($_GET['nisn'])) {
  header("Location: dashboard.php");
  exit;
}

$nisn = $_GET['nisn'];

// SELECT using prepared statement
$stmt = mysqli_prepare($connect, "SELECT * FROM tb_siswa WHERE nisn=?");
mysqli_stmt_bind_param($stmt, "s", $nisn);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$row) {
  header("Location: dashboard.php");
  exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $nama    = $_POST['nama_siswa'];
  $no_hp   = $_POST['no_hp'];
  $sekolah = $_POST['sekolah_asal'];
  $status  = $_POST['status'];
  $nilai   = $_POST['nilai'];
  $alamat  = $_POST['alamat'];

  // UPDATE using prepared statement
  $stmt = mysqli_prepare($connect, "
    UPDATE tb_siswa SET
      nama_siswa=?,
      no_hp=?,
      sekolah_asal=?,
      status=?,
      nilai=?,
      alamat=?
    WHERE nisn=?
  ");
  mysqli_stmt_bind_param($stmt, "ssssiss", $nama, $no_hp, $sekolah, $status, $nilai, $alamat, $nisn);
  mysqli_stmt_execute($stmt);
  mysqli_stmt_close($stmt);

  header("Location: dashboard.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Data Siswa</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">
<div class="min-h-screen flex justify-center items-center">

  <div class="bg-white p-6 rounded shadow w-full max-w-3xl">
    <h2 class="text-xl font-bold mb-4">Edit Data Siswa</h2>

    <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">

      <input value="<?= $row['nama_siswa'] ?>" name="nama_siswa" class="border p-2 rounded" required>
      <input value="<?= $row['no_hp'] ?>" name="no_hp" class="border p-2 rounded" required>
      <input value="<?= $row['sekolah_asal'] ?>" name="sekolah_asal" class="border p-2 rounded" required>

      <select name="status" class="border p-2 rounded" required>
        <option value="Proses" <?= $row['status']=='Proses'?'selected':'' ?>>Proses</option>
        <option value="Lulus" <?= $row['status']=='Lulus'?'selected':'' ?>>Lulus</option>
        <option value="Tidak Lulus" <?= $row['status']=='Tidak Lulus'?'selected':'' ?>>Tidak Lulus</option>
      </select>

      <input value="<?= $row['nilai'] ?>" name="nilai" class="border p-2 rounded" required>

      <div class="md:col-span-2">
        <textarea name="alamat" class="border p-2 rounded w-full" required><?= $row['alamat'] ?></textarea>
      </div>

      <button class="md:col-span-2 bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
        Update Data
      </button>

    </form>
  </div>

</div>
</body>
</html>
  