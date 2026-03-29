<?php
// pastikan koneksi sudah ada
// include 'connect.php';

$data = mysqli_query($connect, "
  SELECT nama_siswa, nisn, status
  FROM tb_siswa
  WHERE status != 'Proses'
  ORDER BY nama_siswa ASC
");

$total = mysqli_num_rows($data);
?>

<section class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-blue-100 py-16 px-4 font-sans">
  <div class="max-w-6xl mx-auto">

    <!-- HEADER -->
    <div class="relative text-center mb-16">
      <div class="absolute inset-0 -z-10 blur-3xl opacity-30 bg-gradient-to-r from-blue-400 to-indigo-500"></div>

      <h1 class="text-blue-700 text-sm font-extrabold uppercase tracking-widest mb-3">
        Portal Akademik
      </h1>

      <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-5">
        Pengumuman Kelulusan PPDB
      </h2>

      <p class="text-gray-600 text-lg max-w-2xl mx-auto">
        SMK ISFI Banjarmasin · Tahun Ajaran <b>2026/2027</b>
      </p>

      <div class="mt-6 flex justify-center gap-4">
        <span class="px-4 py-1.5 bg-blue-600 text-white text-xs font-bold rounded-full shadow">
          RESMI
        </span>
        <span class="px-4 py-1.5 bg-green-600 text-white text-xs font-bold rounded-full shadow">
          TERVERIFIKASI
        </span>
      </div>
    </div>

    <!-- CARD -->
    <div class="bg-white/80 backdrop-blur rounded-3xl shadow-2xl border border-white overflow-hidden">

      <!-- CARD HEADER -->
      <div class="p-6 flex justify-between items-center bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
        <span class="font-bold text-lg">
          📋 Daftar Hasil Kelulusan
        </span>
        <span class="text-xs bg-white/20 px-4 py-1.5 rounded-full font-mono">
          Total: <?= $total; ?> Peserta
        </span>
      </div>

      <?php if($total > 0): ?>
      <!-- TABLE -->
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="bg-gray-100 text-gray-700 text-sm">
              <th class="px-6 py-4 uppercase">Siswa</th>
              <th class="px-6 py-4 uppercase text-center">NISN</th>
              <th class="px-6 py-4 uppercase text-center">Status</th>
            </tr>
          </thead>

          <tbody class="divide-y">
          <?php while($r = mysqli_fetch_assoc($data)): ?>
            <tr class="group hover:bg-blue-50/60 transition duration-300">
              <td class="px-6 py-5">
                <div class="flex items-center gap-4">
                  <div class="w-11 h-11 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center font-bold shadow-md">
                    <?= strtoupper(substr($r['nama_siswa'] ?? '-', 0, 1)); ?>
                  </div>
                  <div>
                    <p class="font-bold text-gray-900">
                      <?= htmlspecialchars($r['nama_siswa']); ?>
                    </p>
                    <p class="text-xs text-gray-500">
                      Calon Siswa Baru
                    </p>
                  </div>
                </div>
              </td>

              <td class="px-6 py-5 text-center font-mono text-gray-600">
                <?= htmlspecialchars($r['nisn']); ?>
              </td>

              <td class="px-6 py-5 text-center">
                <?php if($r['status'] == 'Lulus'): ?>
                  <span class="inline-flex items-center gap-2 bg-green-100 text-green-700 px-4 py-2 rounded-full text-xs font-black shadow-sm">
                    🎉 LULUS
                  </span>
                <?php else: ?>
                  <span class="inline-flex items-center gap-2 bg-red-100 text-red-700 px-4 py-2 rounded-full text-xs font-black shadow-sm">
                    ❌ TIDAK LULUS
                  </span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
      <?php else: ?>

      <!-- EMPTY STATE -->
      <div class="p-20 text-center text-gray-400">
        <div class="text-6xl mb-4">📭</div>
        <p class="italic">Data pengumuman belum tersedia.</p>
      </div>

      <?php endif; ?>

    </div>

    <!-- FOOTER -->
    <div class="mt-12 flex flex-col md:flex-row justify-between items-center text-gray-500 text-sm gap-4">
      <p>© 2026 <b>SMK ISFI Banjarmasin</b>. All rights reserved.</p>
      <div class="flex gap-6">
        <button onclick="window.print()" class="hover:text-blue-600 font-semibold">
          🖨️ Cetak
        </button>
        <a href="?page=login" class="hover:text-blue-600 font-semibold">
          🔙 Kembali
        </a>
      </div>
    </div>

  </div>
</section>
