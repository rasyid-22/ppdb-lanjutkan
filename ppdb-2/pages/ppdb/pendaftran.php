<?php
session_start();

if (!isset($_SESSION['user'])) {
  header("Location: index.php");
  exit;
}

require_once __DIR__ . '/../../config/connection.php';

$user = $_SESSION['user'];

if (isset($_POST['simpan'])) {

    $nama_siswa = $_POST['nama_siswa'];
    $nisn       = $_POST['nisn'];
    $jk         = $_POST['jk'];
    $alamat     = $_POST['alamat'];
    $nama_wali  = $_POST['nama_wali'];
    $telp_wali  = $_POST['telp_wali'];
    $status     = 'Pending';

    $sql = "INSERT INTO pendaftaran 
            (nama_siswa, nisn, jk, alamat, nama_wali, telp_wali, status)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($connect, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        "sssssss",
        $nama_siswa,
        $nisn,
        $jk,
        $alamat,
        $nama_wali,
        $telp_wali,
        $status
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>
                alert('Pendaftaran PPDB berhasil!');
                window.location.href='index.php?page=ppdb';
              </script>";
    } else {
        echo "<script>alert('Pendaftaran gagal');</script>";
    }

    mysqli_stmt_close($stmt);
}
?>

<section class="pt-24 pb-20 bg-gray-100">
  <div class="max-w-3xl mx-auto px-4">

    <!-- CARD -->
    <div class="bg-white rounded-xl shadow border p-6 md:p-8">
      <h2 class="text-2xl font-bold text-center text-blue-700 mb-6">
        Form Pendaftaran PPDB
      </h2>

      <form method="POST" class="space-y-5">

        <!-- Nama -->
        <div>
          <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
          <input type="text"
            name="nama_siswa"
            value="<?= htmlspecialchars($user['nama']); ?>"
            readonly
            class="w-full px-4 py-2 border rounded-lg bg-gray-100">
        </div>

        <!-- NISN -->
        <div>
          <label class="block text-sm font-medium mb-1">NISN</label>
          <input type="text"
            name="nisn"
            value="<?= htmlspecialchars($user['nisn']); ?>"
            readonly
            class="w-full px-4 py-2 border rounded-lg bg-gray-100">
        </div>

        <!-- JK -->
        <div>
          <label class="block text-sm font-medium mb-1">Jenis Kelamin</label>
          <select name="jk" required
            class="w-full px-4 py-2 border rounded-lg">
            <option value="">-- Pilih --</option>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
          </select>
        </div>

        <!-- Alamat -->
        <div>
          <label class="block text-sm font-medium mb-1">Alamat</label>
          <textarea name="alamat" rows="3" required
            class="w-full px-4 py-2 border rounded-lg"></textarea>
        </div>

        <!-- Wali -->
        <div class="grid md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium mb-1">Nama Wali</label>
            <input type="text" name="nama_wali" required
              class="w-full px-4 py-2 border rounded-lg">
          </div>

          <div>
            <label class="block text-sm font-medium mb-1">No. Telp Wali</label>
            <input type="text" name="telp_wali" required
              class="w-full px-4 py-2 border rounded-lg">
          </div>
        </div>

        <!-- BUTTON -->
        <div class="flex justify-between items-center pt-4">
          <a href="index.php?page=ppdb"
             class="text-gray-600 hover:underline">
            ← Kembali
          </a>

          <button type="submit" name="simpan"
            class="bg-blue-600 text-white px-8 py-2 rounded-lg
                   font-semibold hover:bg-blue-700 transition">
            Kirim Pendaftaran
          </button>
        </div>

      </form>
    </div>

  </div>
</section>
