<?php
session_start();
require "config/database.php";

// ambil user login (kalau ada)
$namaSession = $_SESSION['nama'] ?? '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  $nisn     = trim($_POST["nisn"]);
  $nama     = trim($_POST["nama_siswa"]);
  $no_hp    = trim($_POST["no_hp"]);
  $sekolah  = trim($_POST["sekolah_asal"]);
  $asal_status = $_POST["asal_sekolah_status"];
  $alamat   = trim($_POST["alamat"]);
  $nilai    = (int)$_POST["nilai"];

  // VALIDASI
  if (
    empty($nisn) || empty($nama) || empty($no_hp) ||
    empty($sekolah) || empty($asal_status) ||
    empty($alamat)
  ) {
    echo "<script>alert('Semua field wajib diisi!');history.back();</script>";
    exit;
  }

  if (!is_numeric($nisn) || strlen($nisn) < 8) {
    echo "<script>alert('NISN tidak valid!');history.back();</script>";
    exit;
  }

  if ($nilai < 0 || $nilai > 100) {
    echo "<script>alert('Nilai harus 0 - 100');history.back();</script>";
    exit;
  }

  // AMANKAN
  $nisn    = mysqli_real_escape_string($connect, $nisn);
  $nama    = mysqli_real_escape_string($connect, $nama);
  $no_hp   = mysqli_real_escape_string($connect, $no_hp);
  $sekolah = mysqli_real_escape_string($connect, $sekolah);
  $asal_status = mysqli_real_escape_string($connect, $asal_status);
  $alamat  = mysqli_real_escape_string($connect, $alamat);

  // CEK DUPLIKAT
  $cek = mysqli_query($connect, "SELECT id FROM tb_siswa WHERE nisn='$nisn'");
  if (mysqli_num_rows($cek) > 0) {
    echo "<script>alert('NISN sudah terdaftar!');history.back();</script>";
    exit;
  }

  // INSERT (TANPA FILE)
  mysqli_query($connect, "
    INSERT INTO tb_siswa
    (nisn, nama_siswa, no_hp, sekolah_asal, asal_sekolah_status, alamat, nilai, status)
    VALUES
    ('$nisn','$nama','$no_hp','$sekolah','$asal_status','$alamat','$nilai','Proses')
  ");

  echo "<script>
    Swal.fire({
      icon: 'success',
      title: 'Berhasil!',
      text: 'Pendaftaran berhasil!'
    }).then(() => {
      window.location='index.php?page=dashboard-user';
    });
  </script>";
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pendaftaran Siswa</title>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body class="bg-gradient-to-br from-blue-50 via-white to-blue-100">

<div class="flex min-h-screen">

<?php include 'sidebaruser.php'; ?>

<main class="flex-1 p-8">

<!-- HEADER -->
<div class="mb-6">
  <h1 class="text-3xl font-bold text-gray-800">📝 Pendaftaran Siswa</h1>
  <p class="text-gray-500 text-sm">Isi data dengan lengkap dan benar</p>
</div>

<!-- CARD -->
<div class="bg-white p-8 rounded-2xl shadow-xl max-w-5xl">

<div class="bg-blue-100 text-blue-700 p-4 rounded-lg mb-6 text-sm">
  ⚠️ Data tidak bisa diubah setelah disimpan
</div>

<form method="POST" class="grid md:grid-cols-2 gap-5">

<input name="nisn" placeholder="NISN"
  class="border p-3 rounded-lg focus:ring-2 focus:ring-blue-400" required>

<input name="nama_siswa" value="<?= $namaSession ?>"
  placeholder="Nama Siswa"
  class="border p-3 rounded-lg focus:ring-2 focus:ring-blue-400" required>

<input name="no_hp" id="no_hp"
  placeholder="No HP"
  class="border p-3 rounded-lg focus:ring-2 focus:ring-blue-400" required>

<input name="sekolah_asal"
  placeholder="Sekolah Asal"
  class="border p-3 rounded-lg focus:ring-2 focus:ring-blue-400" required>

<select name="asal_sekolah_status"
  class="border p-3 rounded-lg focus:ring-2 focus:ring-blue-400" required>
  <option value="">Status Sekolah</option>
  <option value="Negeri">Negeri</option>
  <option value="Swasta">Swasta</option>
</select>

<input type="number" name="nilai"
  placeholder="Nilai (0-100)"
  class="border p-3 rounded-lg focus:ring-2 focus:ring-blue-400" required>

<textarea name="alamat"
  placeholder="Alamat"
  class="border p-3 rounded-lg md:col-span-2 focus:ring-2 focus:ring-blue-400"
  required></textarea>

<button type="submit"
  class="bg-blue-600 text-white p-3 rounded-lg md:col-span-2 hover:bg-blue-700 transition">
  🚀 Simpan Data
</button>

</form>

</div>

</main>

</div>

<script>
document.getElementById('no_hp').addEventListener('input', function(){
  this.value = this.value.replace(/[^0-9]/g,'');
});
</script>

</body>
</html>