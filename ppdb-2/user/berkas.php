<?php
session_start();
require "config/database.php";

if (!isset($_SESSION['nisn'])) {
  header("Location: index.php");
  exit;
}

$nisn = $_SESSION['nisn'];

// ambil data
$q = mysqli_query($connect, "SELECT * FROM tb_siswa WHERE nisn='$nisn'");
$d = mysqli_fetch_assoc($q);

// fungsi upload
function upload($name, $old) {
  if ($_FILES[$name]['error'] == 0) {

    $file = $_FILES[$name]['name'];
    $tmp  = $_FILES[$name]['tmp_name'];
    $size = $_FILES[$name]['size'];

    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

    // validasi
    if (!in_array($ext, ['jpg','jpeg','png','pdf'])) return $old;
    if ($size > 2000000) return $old;

    $new = uniqid() . "." . $ext;
    move_uploaded_file($tmp, "uploads/" . $new);

    return $new;
  }
  return $old;
}

// proses upload
if (isset($_POST['upload'])) {

  $ijazah = upload('ijazah', $d['ijazah']);
  $foto   = upload('pas_foto', $d['pas_foto']);
  $kk     = upload('kk', $d['kk']);
  $akta   = upload('akta', $d['akta']);

  mysqli_query($connect, "
    UPDATE tb_siswa SET
      ijazah='$ijazah',
      pas_foto='$foto',
      kk='$kk',
      akta='$akta'
    WHERE nisn='$nisn'
  ");

  echo "<script>alert('Berkas berhasil diupdate!');location='berkas.php';</script>";
}

// cek status
$total = 0;
if (!empty($d['ijazah'])) $total++;
if (!empty($d['pas_foto'])) $total++;
if (!empty($d['kk'])) $total++;
if (!empty($d['akta'])) $total++;

$progress = ($total / 4) * 100;
$status = $progress == 100 ? 'Lengkap ✅' : 'Belum Lengkap ⚠️';
?>

<!DOCTYPE html>
<html>
<head>
<title>Berkas Siswa</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-blue-50 to-blue-100">

<div class="flex">

<?php include 'sidebaruser.php'; ?>

<main class="flex-1 p-8">

<h1 class="text-3xl font-bold mb-6">Berkas Pendaftaran</h1>

<!-- STATUS -->
<div class="bg-white p-5 rounded-xl shadow mb-6">
  <p class="text-gray-500 text-sm">Status Berkas</p>
  <h2 class="text-xl font-bold"><?= $status ?></h2>

  <div class="w-full bg-gray-200 rounded-full h-3 mt-3">
    <div class="bg-blue-600 h-3 rounded-full" style="width: <?= $progress ?>%"></div>
  </div>
</div>

<form method="POST" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-6">

<!-- CARD FILE -->
<?php
function card($label, $name, $file) {
  echo '
  <div class="bg-white p-5 rounded-xl shadow">
    <p class="font-semibold mb-2">'.$label.'</p>

    <input type="file" name="'.$name.'" class="mb-3">

    '.(!empty($file) ? '
      <a href="uploads/'.$file.'" target="_blank" class="text-blue-600 text-sm">Lihat File</a>
      <br>
      <img src="uploads/'.$file.'" class="mt-2 w-24 rounded">
    ' : '<p class="text-red-500 text-sm">Belum upload</p>').'
  </div>
  ';
}

card("Ijazah", "ijazah", $d['ijazah']);
card("Pas Foto", "pas_foto", $d['pas_foto']);
card("Kartu Keluarga", "kk", $d['kk']);
card("Akta Kelahiran", "akta", $d['akta']);
?>

<button name="upload"
  class="col-span-2 bg-blue-600 text-white p-3 rounded-xl hover:bg-blue-700">
  💾 Simpan Berkas
</button>

</form>

</main>
</div>

</body>
</html>