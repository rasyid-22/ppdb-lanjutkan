<?php
session_start();
require "config/database.php";

// =====================
// CEK LOGIN
// =====================
if (!isset($_SESSION['user'])) {
  header("Location: ../index.php?page=login");
  exit;
}

// =====================
// AMBIL SESSION
// =====================
$nama  = $_SESSION['user']['nama'] ?? 'User';
$email = $_SESSION['user']['email'] ?? '-';

// =====================
// AMBIL DATA SISWA
// =====================
$query = mysqli_query($connect, "SELECT * FROM tb_siswa WHERE email='$email'");
$data = mysqli_fetch_assoc($query);

// =====================
// DEFAULT
// =====================
$status = $data['status'] ?? 'Belum Daftar';
$berkas = $data['berkas'] ?? 'Belum Upload';

// =====================
// PROGRESS
// =====================
$progress = 0;
if ($data) $progress += 40;
if ($berkas == 'Sudah Upload') $progress += 30;
if ($status == 'Diterima') $progress = 100;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard User</title>

<script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gradient-to-br from-blue-50 via-white to-blue-100">

<div class="flex">

<?php include 'sidebaruser.php'; ?>

<main class="flex-1 p-8">

<!-- HEADER -->
<div class="flex justify-between items-center mb-8">

<div>
  <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
  <p class="text-gray-500 text-sm">Pantau progres pendaftaran kamu</p>
</div>

<!-- PROFILE DROPDOWN -->
<div class="relative">

<button onclick="toggleMenu()" class="flex items-center gap-3 bg-white px-4 py-2 rounded-xl shadow hover:shadow-lg transition">
<?php if(!empty($foto)): ?>
  <img src="<?= $foto ?>" class="w-10 h-10 rounded-full">
<?php else: ?>
  <div class="w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold">
  <?= strtoupper(substr($nama ?? 'U',0,1)) ?>
  </div>
<?php endif; ?>

<div class="text-left">
  <p class="text-sm font-semibold"><?= htmlspecialchars($nama ?? '-') ?></p>
  <p class="text-xs text-gray-500"><?= htmlspecialchars($email ?? '-') ?></p>
</div>

</button>

<!-- DROPDOWN -->
<div id="menu" class="hidden absolute right-0 mt-2 w-40 bg-white rounded-xl shadow-lg overflow-hidden">
  <a href="logout.php" class="block px-4 py-2 hover:bg-red-100 text-red-600">🚪 Logout</a>
</div>

</div>

</div>

<!-- WELCOME -->
<div class="bg-blue-600 text-white p-6 rounded-2xl mb-6 shadow">
  <h2 class="text-lg font-semibold">Halo, <?= htmlspecialchars($nama) ?> 👋</h2>
  <p class="text-sm opacity-80">Pantau progres pendaftaran kamu di sini</p>
</div>

<!-- STATUS CARD -->
<div class="grid md:grid-cols-3 gap-6 mb-8">

<div class="bg-white p-5 rounded-2xl shadow">
  <p class="text-gray-500 text-sm">Status</p>
  <h2 class="text-xl font-bold mt-2
    <?= $status=='Diterima'?'text-green-600':($status=='Ditolak'?'text-red-600':'text-yellow-500') ?>">
    <?= $status ?>
  </h2>
</div>

<div class="bg-white p-5 rounded-2xl shadow">
  <p class="text-gray-500 text-sm">Berkas</p>
  <h2 class="text-xl font-bold mt-2
    <?= $berkas=='Sudah Upload'?'text-green-600':'text-red-500' ?>">
    <?= $berkas ?>
  </h2>
</div>

<div class="bg-white p-5 rounded-2xl shadow">
  <p class="text-gray-500 text-sm">Hasil</p>
  <h2 class="text-xl font-bold mt-2">
    <?= $status=='Proses' ? '-' : $status ?>
  </h2>
</div>

</div>

<!-- PROGRESS BAR -->
<div class="bg-white p-6 rounded-2xl shadow max-w-xl">

<h2 class="font-semibold mb-3 text-gray-700">Progress Pendaftaran</h2>

<div class="w-full bg-gray-200 rounded-full h-4">
  <div class="bg-blue-600 h-4 rounded-full transition-all"
       style="width: <?= $progress ?>%">
  </div>
</div>

<p class="text-sm mt-2 text-gray-600"><?= $progress ?>% selesai</p>

</div>

</main>

</div>

<script>
function toggleMenu(){
  document.getElementById("menu").classList.toggle("hidden");
}
</script>

</body>
</html>