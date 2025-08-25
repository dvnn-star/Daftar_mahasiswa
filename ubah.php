<?php

session_start();

if(!isset($_SESSION["login"])){
    header("Location:login.php");
    exit;
}


require 'functions.php';
$koneksi = mysqli_connect("sql110.infinityfree.com","if0_39773502","Delvinjago12","if0_39773502_phpdasar");


$id = intval($_GET["id"]);
$i = mysqli_query($koneksi,"SELECT * FROM mahasiswa WHERE id = $id");
$mahasiswa = mysqli_fetch_assoc($i);


if(isset($_POST["submit"])){
    if (ubah($_POST) > 0){
        
        echo"<script>
        alert('data berhasil diubah');
        document.location.href = 'index.php';
        </script>";
    } else {
        
        echo"<script>
        alert('data gagal diubah');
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
    <title>Ubah data mahasiswa</title>
</head>
<body>
<h1>Ubah Data Mahasiswa</h1>
<form action="" method = "post">
    <ul>
        <input type="hidden" name="id" value="<?= $mahasiswa["id"] ?>">
        <li>
             <label for="npm">masukkan npm anda  </label>
            <input type="text" id="npm" name="npm" placeholder="Masukkan NPM" required value="<?= $mahasiswa["npm"] ?>">
        </li>
        <li>
            <label for="nama">masukkan nama anda  </label>
            <input type="text" id="nama" name="nama" placeholder="Masukkan Nama" required value="<?= $mahasiswa["nama"] ?>">
        </li>
        <li>
            <label for="email">masukkan email anda  </label>
            <input type="text" id="email" name="email" placeholder="Masukkan Email" required value="<?= $mahasiswa["email"] ?>">
        </li>
        <li>
            <label for="jurusan">masukkan jurusan anda  </label>
            <input type="text" id="jurusan" name="jurusan" placeholder="Masukkan Jurusan" required value="<?= $mahasiswa["jurusan"] ?>">
        </li>
        <li>
            <button type="submit" name="submit">Submit</button>
        </li>
    </ul>
</form>

</body>
</html>