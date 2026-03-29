<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>SMK ISFI BANJARMASIN</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>

<!-- HERO -->
<section
  class="min-h-screen bg-cover bg-center flex items-center justify-center relative"
  style="background-image:url('assets/img/halaman-utama-4.jpg')">

  <div class="absolute inset-0 bg-gradient-to-b from-blue-900/80 via-blue-900/70 to-black/80"></div>

  <div class="relative z-10 text-center text-white px-8 py-10 rounded-2xl backdrop-blur-md bg-white/10 shadow-2xl space-y-6 max-w-xl">

    <h1 class="text-4xl md:text-5xl font-extrabold">
      SMK ISFI BANJARMASIN
    </h1>

    <p class="text-blue-100">
      Sekolah Menengah Kejuruan Islami Berprestasi
    </p>

    <div class="flex flex-col md:flex-row gap-4 justify-center pt-4">

      <button onclick="openAuth('admin')" class="bg-white text-blue-700 px-6 py-3 rounded-xl hover:scale-105">
        Login Admin
      </button>

      <button onclick="openAuth('user')" class="bg-blue-600 text-white px-6 py-3 rounded-xl hover:scale-105">
        Login User
      </button>

      <button onclick="openAuth('register')" class="border border-white px-6 py-3 rounded-xl hover:bg-white hover:text-blue-700">
        Daftar
      </button>

    </div>
  </div>
</section>

<!-- MODAL -->
<div id="authOverlay"
  class="fixed inset-0 hidden items-center justify-center bg-black/60 z-50">

  <div class="bg-white w-full max-w-md rounded-xl overflow-hidden">

    <!-- LOGIN ADMIN -->
    <form action="index.php?page=dashboard" method="POST"
      id="adminForm" class="p-6 space-y-4 hidden">

      <h2 class="text-xl font-bold text-center text-blue-600">Login Admin</h2>

      <input name="email" required placeholder="Email Admin"
        class="w-full border px-3 py-2 rounded">

      <input type="password" name="password" required placeholder="Password"
        class="w-full border px-3 py-2 rounded">

      <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
        Login Admin
      </button>
    </form>

    <!-- LOGIN USER -->
    <form action="index.php?page=dashboard-user" method="POST"
      id="userForm" class="p-6 space-y-4 hidden">

      <h2 class="text-xl font-bold text-center text-blue-600">Login User</h2>

      <input name="email" required placeholder="Email"
        class="w-full border px-3 py-2 rounded">

      <input type="password" name="password" required placeholder="Password"
        class="w-full border px-3 py-2 rounded">

      <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
        Login User
      </button>
    </form>

    <!-- REGISTER -->
    <form action="index.php?page=registrasi" method="POST"
      id="registerForm" class="p-6 space-y-4 hidden">

      <h2 class="text-xl font-bold text-center text-blue-600">Daftar Akun</h2>

      <input name="nama" required placeholder="Nama Lengkap"
        class="w-full border px-3 py-2 rounded">

      <input name="email" required placeholder="Email"
        class="w-full border px-3 py-2 rounded">

      <input type="password" name="password" required placeholder="Password"
        class="w-full border px-3 py-2 rounded">

      <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
        Daftar
      </button>
    </form>

    <!-- BUTTON BAWAH -->
    <div class="text-center pb-4 space-x-3">
      <button onclick="openAuth('admin')" class="text-sm text-blue-600">Admin</button>
      <button onclick="openAuth('user')" class="text-sm text-blue-600">User</button>
      <button onclick="openAuth('register')" class="text-sm text-blue-600">Daftar</button>
      <br>
      <button onclick="closeAuth()" class="text-sm text-gray-500 mt-2">Tutup</button>
    </div>

  </div>
</div>

<!-- SCRIPT -->
<script>
const overlay = document.getElementById('authOverlay');
const adminForm = document.getElementById('adminForm');
const userForm = document.getElementById('userForm');
const registerForm = document.getElementById('registerForm');

function openAuth(type){
  overlay.classList.remove('hidden');
  overlay.classList.add('flex');

  // reset semua
  adminForm.classList.add('hidden');
  userForm.classList.add('hidden');
  registerForm.classList.add('hidden');

  // tampilkan sesuai pilihan
  if(type === 'admin'){
    adminForm.classList.remove('hidden');
  }

  if(type === 'user'){
    userForm.classList.remove('hidden');
  }

  if(type === 'register'){
    registerForm.classList.remove('hidden');
  }
}

function closeAuth(){
  overlay.classList.add('hidden');
}
</script>

</body>
</html>