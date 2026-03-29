<aside class="fixed left-0 top-0 w-64 h-screen bg-gradient-to-b from-blue-700 to-blue-900 text-white flex flex-col">

  <!-- LOGO -->
  <div class="p-6 text-2xl font-extrabold border-b border-blue-600 tracking-wide">
    🎓 PPDB Admin
  </div>

  <!-- PROFIL MINI -->
  <div class="p-4 flex items-center gap-3 border-b border-blue-600">
    <div class="w-10 h-10 rounded-full bg-white text-blue-700 flex items-center justify-center font-bold">
      <?= strtoupper(substr($_SESSION['nama'],0,1)) ?>
    </div>
    <div>
      <p class="text-sm font-semibold"><?= $_SESSION['nama'] ?></p>
      <p class="text-xs text-blue-200"><?= $_SESSION['role'] ?? 'Admin' ?></p>
    </div>
  </div>

  <!-- MENU -->
  <nav class="flex-1 p-4 space-y-2 text-sm">

    <a href="?page=dashboard"
       class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-blue-600 transition
       <?= ($_GET['page'] ?? 'dashboard') == 'dashboard' ? 'bg-blue-600' : '' ?>">
       
      📊 <span>Dashboard</span>
    </a>

    <a href="?page=tambah"
       class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-blue-600 transition
       <?= ($_GET['page'] ?? '') == 'tambah' ? 'bg-blue-600' : '' ?>">
       
      ➕ <span>Tambah Siswa</span>
    </a>

    <a href="?page=data"
       class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-blue-600 transition
       <?= ($_GET['page'] ?? '') == 'data' ? 'bg-blue-600' : '' ?>">
       
      📋 <span>Data Siswa</span>
    </a>

    <a href="profil.php"
       class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-blue-600 transition">
       
      👤 <span>Profil</span>
    </a>

  </nav>

  <!-- FOOTER -->
  <div class="p-4 border-t border-blue-600">
    <a href="logout.php"
       class="flex items-center justify-center gap-2 bg-red-500 hover:bg-red-600 py-2 rounded-lg transition">
       
      🚪 Logout
    </a>
  </div>

</aside>