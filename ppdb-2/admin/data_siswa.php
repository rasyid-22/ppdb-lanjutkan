<?php
require "config/database.php";

// =====================
// VALIDASI KONEKSI
// =====================
if (!$connect) {
  die("Koneksi gagal");
}

// =====================
// PARAMETER
// =====================
$cari   = $_GET['cari'] ?? '';
$status = $_GET['status'] ?? '';

// =====================
// PAGINATION
// =====================
$limit = 10;
$page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page  = max($page, 1);
$offset = ($page - 1) * $limit;

// =====================
// FILTER
// =====================
$where = "WHERE 1=1";

if (!empty($cari)) {
  $cari_db = mysqli_real_escape_string($connect, $cari);
  $where .= " AND nama_siswa LIKE '%$cari_db%'";
}

if (!empty($status)) {
  $status_db = mysqli_real_escape_string($connect, $status);
  $where .= " AND status='$status_db'";
}

// =====================
// TOTAL DATA
// =====================
$qTotal = mysqli_query($connect, "SELECT COUNT(*) as total FROM tb_siswa $where");
$rowTotal = mysqli_fetch_assoc($qTotal);
$totalData = $rowTotal['total'] ?? 0;
$totalPage = ($totalData > 0) ? ceil($totalData / $limit) : 1;

// =====================
// DATA UTAMA
// =====================
$query = "
  SELECT nama_siswa, nisn, status
  FROM tb_siswa
  $where
  ORDER BY nama_siswa ASC
  LIMIT $limit OFFSET $offset
";

$data = mysqli_query($connect, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Siswa</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="flex">

  <!-- SIDEBAR -->
  <?php include "sidebaradmin.php"; ?>

  <!-- CONTENT -->
  <main class="flex-1 ml-6 p-6">

    <!-- HEADER -->
    <div class="mb-6">
      <h1 class="text-3xl font-bold text-gray-800">Data Siswa</h1>
      <p class="text-gray-500">Manajemen data siswa PPDB</p>
    </div>

    <!-- FILTER -->
    <form method="GET" class="bg-white p-4 rounded-xl shadow mb-6 flex flex-col md:flex-row gap-3">

      <input type="text" name="cari"
        value="<?= htmlspecialchars($cari) ?>"
        placeholder="Cari nama siswa..."
        class="px-4 py-2 border rounded-lg w-full md:w-1/3">

      <select name="status" class="px-4 py-2 border rounded-lg">
        <option value="">Semua Status</option>
        <option value="Diterima" <?= $status=='Diterima'?'selected':'' ?>>Diterima</option>
        <option value="Proses" <?= $status=='Proses'?'selected':'' ?>>Proses</option>
        <option value="Ditolak" <?= $status=='Ditolak'?'selected':'' ?>>Ditolak</option>
      </select>

      <button class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
        🔍 Cari
      </button>

      <!-- RESET -->
      <a href="?" class="px-4 py-2 border rounded-lg text-center">
        Reset
      </a>

    </form>

    <!-- TABLE -->
    <div class="bg-white rounded-xl shadow overflow-hidden">

      <div class="p-4 bg-blue-600 text-white flex justify-between">
        <span>Total: <?= $totalData ?> siswa</span>
        <span>Halaman: <?= $page ?> / <?= $totalPage ?></span>
      </div>

      <?php if($data && mysqli_num_rows($data) > 0): ?>
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-gray-100">
            <tr>
              <th class="p-3 text-left">Nama</th>
              <th class="p-3 text-center">NISN</th>
              <th class="p-3 text-center">Status</th>
            </tr>
          </thead>

          <tbody>
          <?php while($r = mysqli_fetch_assoc($data)): ?>
            <tr class="border-b hover:bg-gray-50">

              <td class="p-4 font-semibold">
                <?= htmlspecialchars($r['nama_siswa']) ?>
              </td>

              <td class="p-4 text-center">
                <?= htmlspecialchars($r['nisn']) ?>
              </td>

              <td class="p-4 text-center">
                <?php if($r['status'] == 'Diterima'): ?>
                  <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">
                    DITERIMA
                  </span>
                <?php elseif($r['status'] == 'Proses'): ?>
                  <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">
                    PROSES
                  </span>
                <?php else: ?>
                  <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">
                    DITOLAK
                  </span>
                <?php endif; ?>
              </td>

            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>

      <!-- PAGINATION -->
      <div class="p-4 flex justify-center gap-2 flex-wrap">
        <?php for($i=1; $i <= $totalPage; $i++): ?>
          <a href="?page=<?= $i ?>&cari=<?= urlencode($cari) ?>&status=<?= urlencode($status) ?>"
            class="px-3 py-1 border rounded 
            <?= $i==$page?'bg-blue-600 text-white':'' ?>">
            <?= $i ?>
          </a>
        <?php endfor; ?>
      </div>

      <?php else: ?>
        <div class="p-10 text-center text-gray-400">
          Tidak ada data
        </div>
      <?php endif; ?>

    </div>

  </main>

</div>

</body>
</html>