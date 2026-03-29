<?php
session_start();
require "config/database.php";

$nama = $_SESSION['user']['nama'] ?? 'Admin';

function ambilTotal($connect, $query) {
    $result = mysqli_query($connect, $query);
    if (!$result) return 0;
    $data = mysqli_fetch_assoc($result);
    return $data['total'] ?? 0;
}

$total        = ambilTotal($connect, "SELECT COUNT(*) as total FROM tb_siswa");
$lulus        = ambilTotal($connect, "SELECT COUNT(*) as total FROM tb_siswa WHERE status='Lulus'");
$tidak_lulus  = ambilTotal($connect, "SELECT COUNT(*) as total FROM tb_siswa WHERE status='Tidak Lulus'");
$proses       = ambilTotal($connect, "SELECT COUNT(*) as total FROM tb_siswa WHERE status='Proses'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body class="bg-gradient-to-br from-blue-50 via-white to-blue-100">

<div class="flex">

  <!-- SIDEBAR -->
  <?php include 'sidebaradmin.php'; ?>

  <!-- CONTENT -->
  <main class="flex-1 p-8">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-8">

      <div>
        <h1 class="text-3xl font-bold text-gray-800">Dashboard Admin</h1>
        <p class="text-gray-500 text-sm">Monitoring PPDB secara realtime</p>
      </div>

      <!-- PROFILE -->
      <div class="relative" id="profileWrapper">

        <button id="profileBtn"
          class="flex items-center gap-3 bg-white px-4 py-2 rounded-xl shadow hover:shadow-md transition">

          <div class="w-9 h-9 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold">
            <?= strtoupper(substr($nama,0,1)) ?>
          </div>

          <div class="text-left hidden md:block">
            <p class="text-sm font-semibold"><?= htmlspecialchars($nama) ?></p>
            <span class="text-xs text-gray-500">Administrator</span>
          </div>

          <svg class="w-4 h-4 text-gray-500 transition-transform" id="arrowIcon"
            fill="none" stroke="currentColor" stroke-width="2"
            viewBox="0 0 24 24">
            <path d="M19 9l-7 7-7-7"/>
          </svg>
        </button>

        <!-- DROPDOWN -->
        <div id="profileMenu"
          class="hidden absolute right-0 mt-3 w-56 bg-white rounded-xl shadow-lg opacity-0 scale-95 transition-all duration-200">

          <div class="px-4 py-3 border-b bg-gray-50">
            <p class="font-semibold text-sm"><?= htmlspecialchars($nama) ?></p>
            <p class="text-xs text-gray-500">Admin PPDB</p>
          </div>


          <div class="border-t"></div>

          <a href=index.php?page?=logout" class="block px-4 py-2 text-red-500 hover:bg-red-50 text-sm">🚪 Logout</a>
        </div>

      </div>

    </div>

    <!-- WELCOME BOX -->
    <div class="bg-blue-600 text-white p-6 rounded-2xl mb-6 shadow">
      <h2 class="text-lg font-semibold">Selamat Datang, <?= $nama ?> 👋</h2>
      <p class="text-sm opacity-80">Pantau data PPDB dengan mudah dan cepat</p>
    </div>

    <!-- CARD -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

      <div class="bg-white p-5 rounded-2xl shadow hover:shadow-lg transition">
        <div class="flex justify-between items-center">
          <div>
            <p class="text-gray-500 text-sm">Total Siswa</p>
            <h2 class="text-3xl font-bold text-blue-600"><?= $total ?></h2>
          </div>
          <div class="text-3xl">📊</div>
        </div>
      </div>

      <div class="bg-white p-5 rounded-2xl shadow hover:shadow-lg transition">
        <div class="flex justify-between items-center">
          <div>
            <p class="text-gray-500 text-sm">Lulus</p>
            <h2 class="text-3xl font-bold text-green-600"><?= $lulus ?></h2>
          </div>
          <div class="text-3xl">✅</div>
        </div>
      </div>

      <div class="bg-white p-5 rounded-2xl shadow hover:shadow-lg transition">
        <div class="flex justify-between items-center">
          <div>
            <p class="text-gray-500 text-sm">Tidak Lulus</p>
            <h2 class="text-3xl font-bold text-red-600"><?= $tidak_lulus ?></h2>
          </div>
          <div class="text-3xl">❌</div>
        </div>
      </div>

      <div class="bg-white p-5 rounded-2xl shadow hover:shadow-lg transition">
        <div class="flex justify-between items-center">
          <div>
            <p class="text-gray-500 text-sm">Proses</p>
            <h2 class="text-3xl font-bold text-yellow-500"><?= $proses ?></h2>
          </div>
          <div class="text-3xl">⏳</div>
        </div>
      </div>

    </div>

    <!-- CHART -->
    <div class="bg-white p-6 rounded-2xl shadow w-full md:w-[420px]">
      <h2 class="font-semibold mb-4 text-gray-700">Statistik Kelulusan</h2>
      <canvas id="chart"></canvas>
    </div>

  </main>

</div>

<!-- SCRIPT -->
<script>
// PROFILE
const btn = document.getElementById('profileBtn');
const menu = document.getElementById('profileMenu');
const wrap = document.getElementById('profileWrapper');
const arrow = document.getElementById('arrowIcon');

btn.addEventListener('click', function(e){
  e.stopPropagation();
  menu.classList.toggle('hidden');

  setTimeout(()=>{
    menu.classList.toggle('opacity-0');
    menu.classList.toggle('scale-95');
  },10);

  arrow.classList.toggle('rotate-180');
});

document.addEventListener('click', function(e){
  if (!wrap.contains(e.target)) {
    menu.classList.add('opacity-0','scale-95');
    setTimeout(()=> menu.classList.add('hidden'),150);
    arrow.classList.remove('rotate-180');
  }
});

// CHART
new Chart(document.getElementById('chart'),{
  type:'doughnut',
  data:{
    labels:['Lulus','Tidak Lulus','Proses'],
    datasets:[{
      data:[<?= $lulus ?>, <?= $tidak_lulus ?>, <?= $proses ?>],
      backgroundColor:['#22c55e','#ef4444','#facc15'],
      borderWidth:0
    }]
  },
  options:{
    plugins:{
      legend:{ position:'bottom' }
    },
    cutout:'65%'
  }
});
</script>

</body>
</html>