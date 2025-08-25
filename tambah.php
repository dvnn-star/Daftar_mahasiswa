<?php
session_start();

if(!isset($_SESSION["login"])){
    header("Location:login.php");
    exit;
}
//koneksi ke database
require 'functions.php';
if(isset($_POST["submit"])){
    // var_dump($_POST); 
    // var_dump($_FILES);
    // die;

    if (tambah($_POST) > 0){
        
        echo"<script>
        alert('data berhasil ditambahkan');
        document.location.href = 'index.php';
        </script>";
    } else {
        
        echo"<script>
        alert('data gagal ditambahkan');
        document.location.href = 'index.php';
        </script>";
    };
};

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah data mahasiswa</title>
</head>
<body>
<h1>Tambah Data Mahasiswa</h1>
<form action="" method = "post" enctype="multipart/form-data">
    <ul>
        <li>
            <label for="npm">masukkan npm anda  </label>
            <input type="text" id="npm" name="npm" placeholder="Masukkan NPM" required>
        </li>
        <li>
            <label for="nama">masukkan nama anda  </label>
            <input type="text" id="nama" name="nama" placeholder="Masukkan Nama" required>
        </li>
        <li>
            <label for="email">masukkan email anda  </label>
            <input type="text" id="email" name="email" placeholder="Masukkan Email" required>
        </li>
        <li>
            <label for="jurusan">masukkan jurusan anda  </label>
            <input type="text" id="jurusan" name="jurusan" placeholder="Masukkan Jurusan" required>
        </li>
        <li>
            <label for="gambar">masukkan gambar anda  </label>
            <input type="file" name="gambar" id="gambar" >
        </li>
        <li>
            <button type="submit" name="submit">Submit</button>
        </li>
    </ul>
</form>
</body>
</html>
