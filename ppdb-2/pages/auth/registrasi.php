<?php
session_start();
require "config/database.php";


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = $_POST["nama"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    //validasi form
    /*
    fungsi variabel $error akanmenyimpan error setiap input
    */
    $error =[];

    if (empty($nama)) {
        $error["nama"] = "nama tidak boleh kosong";
    }
    if (empty($email)) {
        $error["email"] = "email tidak boleh kosong";
     }
    if (empty($password)) {
        $error["password"] = "password tidak boleh kosong";
    }

        /*
        kalau ada error kembali ke register.php membawa pesan error
        */
    if(count($error) > 0) {
        $_SESSION['error'] =$error;
        header("Location: masuk.php");
        exit;
    }
    
    //input sudah terisi semua
    if (empty($error)) {
        //enskripsi password
        $password_baru = password_hash($password, PASSWORD_BCRYPT);

        //simpan ke database using prepared statement
        $stmt = mysqli_prepare($connect, "INSERT INTO users(nama,email,password,role) VALUES(?, ?, ?, 'user')");
        mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $password_baru);
        $result = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if($result) {
            header("Location: index.php");
        }
    }
}