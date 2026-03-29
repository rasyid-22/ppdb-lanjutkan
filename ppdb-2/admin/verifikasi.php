<?php
require "config/database.php";

// ==================
// PROSES AKSI (AMAN)
// ==================
if (isset($_GET['acc'])) {
  $id = (int) $_GET['acc'];

  mysqli_query($connect, "UPDATE tb_siswa SET status='Lulus' WHERE id=$id");

  echo "<script>window.location='index.php?page=verifikasi';</script>";
  exit;
}

if (isset($_GET['tolak'])) {
  $id = (int) $_GET['tolak'];

  mysqli_query($connect, "UPDATE tb_siswa SET status='Tidak Lulus' WHERE id=$id");

  echo "<script>window.location='index.php?page=verifikasi';</script>";
  exit;
}

// ==================
// AMBIL DATA
// ==================
$data = mysqli_query($connect, "
  SELECT * FROM tb_siswa 
  WHERE status='Proses' 
  ORDER BY nilai DESC
");
?>

<div class="flex">

  <!-- SIDEBAR -->
  <?php include 'sidebaradmin.php'; ?>

  <!-- CONTENT -->
  <main class="flex-1 ml-6 p-6 bg-gradient-to-br from-blue-50 via-white to-blue-100 min-h-screen">

    <div class="bg-white rounded-2xl shadow-lg p-6">

      <!-- HEADER -->
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-700">
          Verifikasi Siswa
        </h1>

        <span class="bg-yellow-100 text-yellow-700 px-4 py-1 rounded-full text-sm">
          Status: Proses
        </span>
      </div>

      <!-- TABLE -->
      <div class="overflow-x-auto">
        <table class="w-full text-sm">

          <thead>
            <tr class="bg-blue-600 text-white">
              <th class="p-3 text-left">No</th>
              <th class="p-3 text-left">Nama</th>
              <th class="p-3 text-left">Sekolah</th>
              <th class="p-3 text-left">Nilai</th>
              <th class="p-3 text-center">Aksi</th>
            </tr>
          </thead>

          <tbody>
          <?php $no=1; while($d = mysqli_fetch_assoc($data)): ?>
            <tr class="border-b hover:bg-gray-50 transition">

              <td class="p-3"><?= $no++ ?></td>

              <td class="p-3 font-medium text-gray-700">
                <?= htmlspecialchars($d['nama_siswa']) ?>
              </td>

              <td class="p-3">
                <?= htmlspecialchars($d['sekolah_asal']) ?>
              </td>

              <td class="p-3 font-semibold text-blue-600">
                <?= $d['nilai'] ?>
              </td>

              <td class="p-3 text-center">
                <div class="flex justify-center gap-2">

                  <!-- LULUS -->
                  <a href="?page=verifikasi&acc=<?= $d['id'] ?>"
                    onclick="return confirm('Yakin ingin meluluskan siswa ini?')"
                    class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-lg text-xs shadow">
                    ✔ Lulus
                  </a>

                  <!-- TOLAK -->
                  <a href="?page=verifikasi&tolak=<?= $d['id'] ?>"
                    onclick="return confirm('Yakin ingin menolak siswa ini?')"
                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg text-xs shadow">
                    ✖ Tolak
                  </a>

                </div>
              </td>

            </tr>
          <?php endwhile; ?>

          <?php if(mysqli_num_rows($data) == 0): ?>
            <tr>
              <td colspan="5" class="text-center p-6 text-gray-500">
                Tidak ada data untuk diverifikasi
              </td>
            </tr>
          <?php endif; ?>

          </tbody>

        </table>
      </div>

    </div>

  </main>

</div>