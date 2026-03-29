<?php
session_start();
require "config/database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  // =====================
  // AMBIL DATA
  // =====================
  $nisn     = $_POST["nisn"] ?? '';
  $nama     = $_POST["nama_siswa"] ?? '';
  $no_hp    = $_POST["no_hp"] ?? '';
  $sekolah  = $_POST["sekolah_asal"] ?? '';
  $asal_status = $_POST["asal_sekolah_status"] ?? '';
  $alamat   = $_POST["alamat"] ?? '';
  $nilai    = $_POST["nilai"] ?? '';

  // ADMIN LOGIN
  $admin = $_SESSION['nama_admin'] ?? 'Admin';

  // =====================
  // VALIDASI WAJIB
  // =====================
  if (
    $nisn == '' || $nama == '' || $no_hp == '' ||
    $sekolah == '' || $asal_status == '' ||
    $alamat == '' || $nilai == ''
  ) {
    echo "<script>alert('Semua field wajib diisi!');history.back();</script>";
    exit;
  }

  // =====================
  // AMANKAN INPUT
  // =====================
  $nisn    = mysqli_real_escape_string($connect, $nisn);
  $nama    = mysqli_real_escape_string($connect, $nama);
  $no_hp   = mysqli_real_escape_string($connect, $no_hp);
  $sekolah = mysqli_real_escape_string($connect, $sekolah);
  $asal_status = mysqli_real_escape_string($connect, $asal_status);
  $alamat  = mysqli_real_escape_string($connect, $alamat);
  $nilai   = (int)$nilai;

  // =====================
  // CEK NISN DUPLIKAT
  // =====================
  $cek = mysqli_query($connect, "SELECT id FROM tb_siswa WHERE nisn='$nisn'");
  if (mysqli_num_rows($cek) > 0) {
    echo "<script>alert('❌ NISN sudah terdaftar!');history.back();</script>";
    exit;
  }

  // =====================
  // FUNCTION UPLOAD
  // =====================
  function uploadFile($file, $folder, $nisn) {

    if ($file['error'] === 4) {
      echo "<script>alert('Semua file wajib diupload!');history.back();</script>";
      exit;
    }

    $namaFile = $file['name'];
    $tmp      = $file['tmp_name'];
    $size     = $file['size'];

    $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','pdf'];

    if (!in_array($ext, $allowed)) {
      echo "<script>alert('Format file tidak valid!');history.back();</script>";
      exit;
    }

    if ($size > 2000000) {
      echo "<script>alert('File terlalu besar! Max 2MB');history.back();</script>";
      exit;
    }

    if ($folder == 'pas_foto') {
      if (!getimagesize($tmp)) {
        echo "<script>alert('Pas foto harus berupa gambar!');history.back();</script>";
        exit;
      }
    }

    $namaBaru = $nisn . "_" . $folder . "." . $ext;
    $path = "uploads/$folder/" . $namaBaru;

    move_uploaded_file($tmp, $path);

    return $namaBaru;
  }

  // =====================
  // PROSES UPLOAD
  // =====================
  $ijazah   = uploadFile($_FILES['ijazah'], 'ijazah', $nisn);
  $pas_foto = uploadFile($_FILES['pas_foto'], 'pas_foto', $nisn);
  $kk       = uploadFile($_FILES['kk'], 'kk', $nisn);
  $akta     = uploadFile($_FILES['akta'], 'akta', $nisn);

  // =====================
  // INSERT DATA
  // =====================
  mysqli_query($connect, "
    INSERT INTO tb_siswa
    (nisn, nama_siswa, no_hp, sekolah_asal, asal_sekolah_status, alamat, nilai, status,
     ijazah, pas_foto, kk, akta, diinput_oleh)
    VALUES
    ('$nisn','$nama','$no_hp','$sekolah','$asal_status','$alamat','$nilai','Proses',
     '$ijazah','$pas_foto','$kk','$akta','$admin')
  ");

  header("Location: data_siswa.php?success=1");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Siswa</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-blue-50 via-white to-blue-100 min-h-screen">

<div class="flex">

  <!-- SIDEBAR -->
  <?php include 'sidebaradmin.php'; ?>

  <!-- CONTENT -->
  <main class="flex-1 ml-6 p-6">

    <div class="max-w-5xl mx-auto bg-white p-8 rounded-2xl shadow-lg">

      <h1 class="text-2xl font-bold mb-2">Tambah Data Siswa</h1>

      <!-- INFO ADMIN -->
      <div class="mb-4 text-sm text-gray-600">
        Input oleh: <b><?php echo $_SESSION['nama_admin'] ?? 'Admin'; ?></b>
      </div>

      <form method="POST" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-4">

        <input name="nisn" required placeholder="NISN" class="border p-3 rounded-lg">
        <input name="nama_siswa" required placeholder="Nama Siswa" class="border p-3 rounded-lg">
        <input name="no_hp" required placeholder="No HP" class="border p-3 rounded-lg">
        <input name="sekolah_asal" required placeholder="Sekolah Asal" class="border p-3 rounded-lg">

        <select name="asal_sekolah_status" required class="border p-3 rounded-lg">
          <option value="">Pilih Status Sekolah</option>
          <option value="Negeri">Negeri</option>
          <option value="Swasta">Swasta</option>
        </select>

        <input type="number" name="nilai" required placeholder="Nilai" class="border p-3 rounded-lg">

        <textarea name="alamat" required placeholder="Alamat"
          class="border p-3 rounded-lg md:col-span-2"></textarea>

        <!-- UPLOAD FILE -->
      <!-- IJAZAH / SKL -->
<div>
  <label class="block text-sm font-semibold mb-1">
    Upload Ijazah / SKL
  </label>
  <input type="file" name="ijazah" required
    class="border p-3 rounded-lg w-full">
  <small class="text-gray-500">
    Format: PDF/JPG/PNG (Max 2MB)
  </small>
</div>

<!-- PAS FOTO -->
<div>
  <label class="block text-sm font-semibold mb-1">
    Upload Pas Foto
  </label>
  <input type="file" name="pas_foto" required
    class="border p-3 rounded-lg w-full">
  <small class="text-gray-500">
    Format: JPG/PNG, background bebas (Max 2MB)
  </small>
</div>

<!-- KARTU KELUARGA -->
<div>
  <label class="block text-sm font-semibold mb-1">
    Upload Kartu Keluarga (KK)
  </label>
  <input type="file" name="kk" required
    class="border p-3 rounded-lg w-full">
  <small class="text-gray-500">
    Format: PDF/JPG/PNG (Max 2MB)
  </small>
</div>

<!-- AKTA KELAHIRAN -->
<div>
  <label class="block text-sm font-semibold mb-1">
    Upload Akta Kelahiran
  </label>
  <input type="file" name="akta" required
    class="border p-3 rounded-lg w-full">
  <small class="text-gray-500">
    Format: PDF/JPG/PNG (Max 2MB)
  </small>
</div>

      </form>

    </div>

  </main>

</div>

</body>
</html>