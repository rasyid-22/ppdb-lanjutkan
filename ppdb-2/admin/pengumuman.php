<?php
require "config/database.php";

// AMBIL DATA
$data = mysqli_query($connect, "
  SELECT nama_siswa, nisn, status
  FROM tb_siswa
  WHERE status != 'Proses'
  ORDER BY status DESC, nama_siswa ASC
");

// HITUNG TOTAL
$lulus = mysqli_query($connect, "SELECT COUNT(*) as total FROM tb_siswa WHERE status='Lulus'");
$tidak = mysqli_query($connect, "SELECT COUNT(*) as total FROM tb_siswa WHERE status='Tidak Lulus'");

$lulus = mysqli_fetch_assoc($lulus)['total'];
$tidak = mysqli_fetch_assoc($tidak)['total'];
?>

<div class="flex">

  <!-- SIDEBAR -->
  <?php include 'sidebaradmin.php'; ?>

  <!-- CONTENT -->
  <main class="flex-1 ml-6 p-6 bg-gradient-to-br from-blue-50 via-white to-blue-100 min-h-screen">

    <!-- HEADER -->
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-700">
        Pengumuman Kelulusan
      </h1>
      <p class="text-gray-500 text-sm">
        Hasil seleksi siswa PPDB
      </p>
    </div>

    <!-- STATISTIK -->
    <div class="grid md:grid-cols-2 gap-4 mb-6">

      <div class="bg-green-100 text-green-700 p-4 rounded-xl shadow">
        <h2 class="text-sm">Total Lulus</h2>
        <p class="text-2xl font-bold"><?= $lulus ?></p>
      </div>

      <div class="bg-red-100 text-red-700 p-4 rounded-xl shadow">
        <h2 class="text-sm">Tidak Lulus</h2>
        <p class="text-2xl font-bold"><?= $tidak ?></p>
      </div>

    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-2xl shadow-lg p-6">

      <div class="overflow-x-auto">
        <table class="w-full text-sm">

          <thead>
            <tr class="bg-blue-600 text-white">
              <th class="p-3 text-left">No</th>
              <th class="p-3 text-left">Nama</th>
              <th class="p-3 text-left">NISN</th>
              <th class="p-3 text-center">Status</th>
            </tr>
          </thead>

          <tbody>
          <?php $no=1; while($d=mysqli_fetch_assoc($data)): ?>
            <tr class="border-b hover:bg-gray-50 transition">

              <td class="p-3"><?= $no++ ?></td>

              <td class="p-3 font-medium text-gray-700">
                <?= htmlspecialchars($d['nama_siswa']) ?>
              </td>

              <td class="p-3">
                <?= htmlspecialchars($d['nisn']) ?>
              </td>

              <td class="p-3 text-center">
                <?php if($d['status']=='Lulus'): ?>
                  <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                    🎉 Lulus
                  </span>
                <?php else: ?>
                  <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">
                    ❌ Tidak Lulus
                  </span>
                <?php endif; ?>
              </td>

            </tr>
          <?php endwhile; ?>

          <?php if(mysqli_num_rows($data) == 0): ?>
            <tr>
              <td colspan="4" class="text-center p-6 text-gray-500">
                Belum ada pengumuman
              </td>
            </tr>
          <?php endif; ?>

          </tbody>

        </table>
      </div>

    </div>

  </main>

</div>