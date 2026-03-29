<?php
require "config/database.php";

// HITUNG DATA
$total = mysqli_fetch_assoc(mysqli_query($connect,"SELECT COUNT(*) as t FROM tb_siswa"))['t'];
$lulus = mysqli_fetch_assoc(mysqli_query($connect,"SELECT COUNT(*) as t FROM tb_siswa WHERE status='Lulus'"))['t'];
$tidak = mysqli_fetch_assoc(mysqli_query($connect,"SELECT COUNT(*) as t FROM tb_siswa WHERE status='Tidak Lulus'"))['t'];
?>

<div class="flex">

  <!-- SIDEBAR -->
  <?php include 'sidebaradmin.php'; ?>

  <!-- CONTENT -->
  <main class="flex-1 ml-6 p-6 bg-gradient-to-br from-blue-50 via-white to-blue-100 min-h-screen">

    <!-- HEADER -->
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-700">
        Dashboard Laporan
      </h1>
      <p class="text-gray-500 text-sm">
        Ringkasan data PPDB
      </p>
    </div>

    <!-- CARD STATISTIK -->
    <div class="grid md:grid-cols-3 gap-6">

      <!-- TOTAL -->
      <div class="bg-white p-6 rounded-2xl shadow-lg flex items-center gap-4 hover:scale-105 transition">

        <div class="bg-blue-100 text-blue-600 p-4 rounded-xl text-xl">
          📊
        </div>

        <div>
          <p class="text-gray-500 text-sm">Total Siswa</p>
          <h2 class="text-2xl font-bold text-gray-700"><?= $total ?></h2>
        </div>

      </div>

      <!-- LULUS -->
      <div class="bg-white p-6 rounded-2xl shadow-lg flex items-center gap-4 hover:scale-105 transition">

        <div class="bg-green-100 text-green-600 p-4 rounded-xl text-xl">
          🎉
        </div>

        <div>
          <p class="text-gray-500 text-sm">Lulus</p>
          <h2 class="text-2xl font-bold text-green-600"><?= $lulus ?></h2>
        </div>

      </div>

      <!-- TIDAK LULUS -->
      <div class="bg-white p-6 rounded-2xl shadow-lg flex items-center gap-4 hover:scale-105 transition">

        <div class="bg-red-100 text-red-600 p-4 rounded-xl text-xl">
          ❌
        </div>

        <div>
          <p class="text-gray-500 text-sm">Tidak Lulus</p>
          <h2 class="text-2xl font-bold text-red-600"><?= $tidak ?></h2>
        </div>

      </div>

    </div>

    <!-- PROGRESS BAR -->
    <?php
    $persen_lulus = $total > 0 ? round(($lulus / $total) * 100) : 0;
    ?>

    <div class="bg-white mt-8 p-6 rounded-2xl shadow-lg">

      <h2 class="text-lg font-semibold mb-4 text-gray-700">
        Persentase Kelulusan
      </h2>

      <div class="w-full bg-gray-200 rounded-full h-4">
        <div class="bg-green-500 h-4 rounded-full transition-all"
             style="width: <?= $persen_lulus ?>%">
        </div>
      </div>

      <p class="mt-2 text-sm text-gray-600">
        <?= $persen_lulus ?>% siswa dinyatakan lulus
      </p>

    </div>

  </main>

</div>