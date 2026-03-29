<form action="index.php?page=dashboard-user" method="POST"
  class="p-6 space-y-4">

  <h2 class="text-xl font-bold text-center text-blue-600">
    Login User
  </h2>

  <!-- ALERT ERROR -->
  <?php if (isset($_GET['error'])): ?>
    <div class="bg-red-100 text-red-700 p-2 rounded text-sm text-center">
      <?php
        if ($_GET['error'] == 'akun') echo "Akun tidak ditemukan";
        elseif ($_GET['error'] == 'password') echo "Password salah";
        elseif ($_GET['error'] == 'kosong') echo "Data belum lengkap";
      ?>
    </div>
  <?php endif; ?>

  <input type="email" name="email" required placeholder="Email"
    class="w-full border px-3 py-2 rounded">

  <input type="password" name="password" required placeholder="Password"
    class="w-full border px-3 py-2 rounded">

  <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
    Login User
  </button>

</form>