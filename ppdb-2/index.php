<?php
// routes
require_once __DIR__ . '/routes/web.php';
require_once __DIR__ . '/config/database.php';

// ambil page dari URL
$page = $_GET['page'] ?? '/';

// tentukan file konten
$content = $routes[$page] ?? null;

// cek apakah halaman admin
$isAdmin = in_array($page, ['dashboard','tambah','edit','hapus','data','laporan','pengumuman','verifikasi','dashboard-user','pendaftran','pengumuman-user','berkas']);
$isUser = in_array($page, ['dashboard-user']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK ISFI BANJARMASIN</title>
    <link rel="icon" type="image/png" href="assets/img/logo.jpg     ">
    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex flex-col min-h-screen">

    <!-- NAVBAR (NON-ADMIN) -->
    <?php
    if (!$isAdmin) {
        include __DIR__ . '/partials/navbar.php';
    }
    ?>


    <!-- CONTENT -->
    <main>
        <?php
        if ($content && file_exists(__DIR__ . '/' . $content)) {
            include __DIR__ . '/' . $content;
        } else {
            echo '
            <div class="min-h-[60vh] flex items-center justify-center">
                <h1 class="text-3xl font-bold text-red-600">
                    404 - Halaman tidak ditemukan
                </h1>
            </div>';
        }
        ?>
    </main>

    <!-- FOOTER -->
    <?php include 'partials/footer.php'?>

</body>
</html>
