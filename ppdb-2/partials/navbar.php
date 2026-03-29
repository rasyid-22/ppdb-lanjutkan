<!-- NAVBAR -->
<nav class="bg-white shadow fixed top-0 left-0 w-full z-50">
  <div class="max-w-7xl mx-auto px-4">
    <div class="flex justify-between items-center h-16">

      <!-- Logo -->
      <div class="flex items-center gap-2 font-bold text-blue-600">
        <img src="assets/img/logo.jpg" class="w-8 h-8 object-contain" alt="Logo">
        <span class="hidden sm:block">SMK ISFI BANJARMASIN</span>
      </div>

      <!-- Menu Desktop -->
      <div class="hidden md:flex items-center gap-6 text-sm font-medium text-gray-700">
        <a href="?page=/" class="hover:text-blue-600 transition">Beranda</a>
        <a href="?page=profil" class="hover:text-blue-600 transition">Profil</a>
        <a href="?page=jurusan" class="hover:text-blue-600 transition">Jurusan</a>
        <a href="?page=fasilitas" class="hover:text-blue-600 transition">Fasilitas</a>
        <a href="?page=kontak" class="hover:text-blue-600 transition">Kontak</a>
        <a href="?page=login"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-500 transition">
          PPDB
        </a>
      </div>

      <!-- Hamburger -->
      <button id="mobile-menu-button"
        class="md:hidden text-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-400 rounded"
        aria-label="Toggle Menu"
        aria-expanded="false">
        <svg xmlns="http://www.w3.org/2000/svg"
             class="h-6 w-6"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor">
          <path stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>

    </div>
  </div>

  <!-- Mobile Menu -->
  <div id="mobile-menu"
       class="md:hidden hidden bg-white border-t shadow">
    <div class="flex flex-col px-4 py-3 space-y-2 text-sm">
      <a href="?page=/" class="py-2 hover:text-blue-600">Beranda</a>
      <a href="?page=profil" class="py-2 hover:text-blue-600">Profil</a>
      <a href="?page=jurusan" class="py-2 hover:text-blue-600">Jurusan</a>
      <a href="?page=fasilitas" class="py-2 hover:text-blue-600">Fasilitas</a>
      <a href="?page=kontak" class="py-2 hover:text-blue-600">Kontak</a>
      <a href="?page=login"
         class="mt-2 bg-blue-600 text-white py-2 rounded-lg text-center hover:bg-blue-500 transition">
        PPDB
      </a>
    </div>
  </div>
</nav>

<!-- SPACER (WAJIB karena navbar fixed) -->
<div class="h-16"></div>

<!-- JS -->
<script>
  const btn = document.getElementById('mobile-menu-button');
  const menu = document.getElementById('mobile-menu');

  btn.addEventListener('click', () => {
    const expanded = btn.getAttribute('aria-expanded') === 'true';
    btn.setAttribute('aria-expanded', !expanded);
    menu.classList.toggle('hidden');
  });
</script>
