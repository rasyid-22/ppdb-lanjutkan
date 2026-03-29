<section 
  class="relative bg-cover bg-center py-28"
  style="background-image: url('assets/img/halaman-utama-4.jpg');"
>
  <!-- Overlay -->
  <div class="absolute inset-0 bg-blue-900/85"></div>

  <!-- Content -->
  <div class="relative max-w-6xl mx-auto px-4 text-center text-white z-10">

    <!-- Badge -->
    <span class="inline-block mb-5 px-5 py-1 text-sm font-medium 
                 bg-white/20 rounded-full">
      Penerimaan Peserta Didik Baru
    </span>

    <!-- Heading -->
    <h1 class="text-4xl md:text-5xl font-bold mb-4">
      PPDB ONLINE <?= date('Y'); ?>
    </h1>

    <p class="text-white/85 max-w-2xl mx-auto mb-10">
      Bergabunglah bersama SMK ISFI Banjarmasin dan jadilah bagian dari
      generasi unggul, terampil, serta siap kerja di dunia industri.
    </p>

    <!-- Action Card -->
    <div class="bg-white/10 backdrop-blur-md border border-white/20 
                rounded-2xl p-8 max-w-xl mx-auto">

      <div class="flex flex-col sm:flex-row justify-center gap-4 mb-6">
        <a 
          href="?page=ppdb-daftar"
          class="bg-white text-blue-600 px-8 py-3 rounded-lg 
                 font-semibold hover:bg-gray-200 transition"
        >
          📝 Daftar Sekarang
        </a>

        <a 
          href="?page=ppdb-pengumuman"
          class="border border-white px-8 py-3 rounded-lg 
                 font-semibold hover:bg-white hover:text-blue-600 transition"
        >
          📢 Pengumuman
        </a>
      </div>

      <!-- Info Singkat -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm text-white/90">
        <div class="flex items-center justify-center gap-2">
          ⏱️ <span>Proses Mudah</span>
        </div>
        <div class="flex items-center justify-center gap-2">
          💻 <span>Online & Offline</span>
        </div>
        <div class="flex items-center justify-center gap-2">
          🎓 <span>Jurusan Unggulan</span>
        </div>
      </div>

    </div>

  </div>
</section>
