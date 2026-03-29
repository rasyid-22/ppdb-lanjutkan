<?php
require "config/database.php";

$edit = isset($_GET['nisn']);
$data = ['nisn'=>'','nama_siswa'=>'','no_hp'=>'','sekolah_asal'=>'','status'=>'','alamat'=>'','nilai'=>''];

if ($edit) {
  $nisn = $_GET['nisn'];
  $stmt = mysqli_prepare($connect, "SELECT * FROM tb_siswa WHERE nisn=?");
  mysqli_stmt_bind_param($stmt, "s", $nisn);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  $data = mysqli_fetch_assoc($result);
  mysqli_stmt_close($stmt);
}

if ($_SERVER['REQUEST_METHOD']=='POST') {
  if ($edit) {
    $stmt = mysqli_prepare($connect, "
      UPDATE tb_siswa SET
      nama_siswa=?,
      no_hp=?,
      sekolah_asal=?,
      nilai=?,
      alamat=?
      WHERE nisn=?
    ");
    mysqli_stmt_bind_param($stmt, "ssssss", $_POST['nama_siswa'], $_POST['no_hp'], $_POST['sekolah_asal'], $_POST['nilai'], $_POST['alamat'], $nisn);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
  } else {
    $stmt = mysqli_prepare($connect, "
      INSERT INTO tb_siswa (nisn, nama_siswa, no_hp, sekolah_asal, status_sekolah, status, alamat, nilai) VALUES (?, ?, ?, ?, 'Proses', ?, ?, ?)
    ");
    mysqli_stmt_bind_param($stmt, "sssssss", $_POST['nisn'], $_POST['nama_siswa'], $_POST['no_hp'], $_POST['sekolah_asal'], $_POST['alamat'], $_POST['nilai'], $status = 'Proses');
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
  }
  header("Location: ?page=dashboard");
}
?>

<h2><?= $edit ? 'Edit' : 'Tambah' ?> Data Siswa</h2>

<form method="POST">
<input name="nisn" value="<?= $data['nisn'] ?>" <?= $edit?'readonly':'' ?> placeholder="NISN"><br>
<input name="nama_siswa" value="<?= $data['nama_siswa'] ?>" placeholder="Nama"><br>
<input name="no_hp" value="<?= $data['no_hp'] ?>" placeholder="No HP"><br>
<input name="sekolah_asal" value="<?= $data['sekolah_asal'] ?>" placeholder="Sekolah"><br>
<input name="nilai" value="<?= $data['nilai'] ?>" placeholder="Nilai"><br>
<textarea name="alamat"><?= $data['alamat'] ?></textarea><br>
<button>Simpan</button>
</form>
