<aside class="w-64 bg-gradient-to-b from-blue-700 to-indigo-700 text-white min-h-screen flex flex-col shadow-xl">

  <!-- HEADER -->
  <div class="p-6 border-b border-white/20">
    <h2 class="text-2xl font-extrabold">🎓 ADMIN PPDB</h2>
    <p class="text-xs text-blue-200">Sistem Manajemen</p>
  </div>

  <!-- MENU -->
  <nav class="flex-1 px-4 py-6 space-y-2 text-sm font-medium">

    <!-- DASHBOARD -->
    <a href="index.php?page=dashboard"
      class="flex items-center justify-between px-4 py-2 rounded-lg hover:bg-white/20 <?= ($_GET['page'] ?? '')=='dashboard'?'bg-white/20':'' ?>">
      <div class="flex items-center gap-3">
        🏠 <span>Dashboard</span>
      </div>
    </a>

    <!-- DATA SISWA -->
    <a href="index.php?page=data"
      class="flex items-center justify-between px-4 py-2 rounded-lg hover:bg-white/20 <?= ($_GET['page'] ?? '')=='data'?'bg-white/20':'' ?>">
      <div class="flex items-center gap-3">
        📋 <span>Data Siswa</span>
      </div>
    </a>

    <!-- TAMBAH SISWA -->
    <a href="index.php?page=tambah"
      class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-white/20 <?= ($_GET['page'] ?? '')=='tambah'?'bg-white/20':'' ?>">
      ➕ <span>Tambah Siswa</span>
    </a>

    <!-- VERIFIKASI -->
    <a href="index.php?page=verifikasi"
      class="flex items-center justify-between px-4 py-2 rounded-lg hover:bg-white/20 <?= ($_GET['page'] ?? '')=='verifikasi'?'bg-white/20':'' ?>">
      
      <div class="flex items-center gap-3">
        ✔️ <span>Verifikasi</span>
      </div>

      <!-- BADGE NOTIF -->
      <?php
      $qNotif = mysqli_query($connect, "SELECT COUNT(*) as jml FROM tb_siswa WHERE status='Proses'");
      $notif = mysqli_fetch_assoc($qNotif)['jml'] ?? 0;
      if($notif > 0):
      ?>
      <span class="bg-red-500 text-xs px-2 py-0.5 rounded-full"><?= $notif ?></span>
      <?php endif; ?>

    </a>

    <!-- PENGUMUMAN -->
    <a href="index.php?page=pengumuman"
      class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-white/20 <?= ($_GET['page'] ?? '')=='pengumuman'?'bg-white/20':'' ?>">
      📢 <span>Pengumuman</span>
    </a>

    <!-- LAPORAN -->
    <a href="index.php?page=laporan"
      class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-white/20 <?= ($_GET['page'] ?? '')=='laporan'?'bg-white/20':'' ?>">
      📊 <span>Laporan</span>
    </a>

  </nav>

  <!-- FOOTER -->
  <div class="p-4 border-t border-white/20">

    <div class="flex items-center gap-3 mb-3">
      <div class="w-10 h-10 bg-white text-blue-700 rounded-full flex items-center justify-center font-bold">
        <?= strtoupper(substr($_SESSION['nama'] ?? 'A',0,1)) ?>
      </div>
      <div>
        <p class="text-sm font-semibold"><?= $_SESSION['nama'] ?? 'Admin' ?></p>
        <p class="text-xs text-blue-200">Administrator</p>
      </div>
    </div>

    <a href="index.php?page?=logout"
      class="flex items-center justify-center gap-2 bg-red-500 hover:bg-red-600 transition px-3 py-2 rounded-lg text-sm font-semibold">
      🚪 Logout
    </a>

  </div>

</aside>