    <?php
    $routes = [
        // PUBLIC
        '/'                 => 'pages/home.php',
        'profil'            => 'pages/profil.php',
        'jurusan'           => 'pages/jurusan.php',
        'fasilitas'         => 'pages/fasilitas.php',
        'kontak'            => 'pages/kontak.php',

        // PPDB
        'ppdb-daftar'       => 'pages/ppdb/pendaftaran.php',
        'ppdb-pengumuman'   => 'pages/ppdb/pengumuman.php',  

        // AUTH
        'login'             => 'pages/auth/masuk.php',
        'logout'            => 'pages/auth/logout.php',
        'user-login-proses' => 'pages/auth/user_login_proses.php',
        'registrasi'        => 'pages/auth/registrasi.php',
        'success'           => 'pages/auth/registrasi_success.php',
        'login-user'        => 'pages/auth/login_user.php',
        
        // ADMIN
        'dashboard'         => 'admin/dashboard.php',
        'admin-login-proses'=> 'pages/auth/admin_login_proses.php',
        'tambah'            => 'admin/create.php',
        'edit'              => 'admin/edit.php',
        'hapus'             => 'admin/delete.php',
        'sidebar'           => 'admin/sidebar.php',
        'data'              => 'admin/data_siswa.php',
        'verifikasi'        => 'admin/verifikasi.php',
        'pengumuman'        => 'admin/pengumuman.php',
        'laporan'           => 'admin/laporan.php',
        'logout-admin'      => 'admin/logout.php', 

        // USER
        'dashboard-user'    => 'user/dashboard.php',
        'pendaftran'        => 'user/pendaftaran.php',
        'sidebar-user'      => 'user/sidebaruser.php',
        'pengumuman-user'   => 'user/pengumuman.php', 
        'berkas'            => 'user/berkas.php',
        'proses'            => 'user/loginproses.php',

    ];
    ?>
