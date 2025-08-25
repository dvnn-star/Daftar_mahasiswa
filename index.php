<?php
session_start();

if(!isset($_SESSION["login"])){
    header("Location: login.php");
    exit;
}


// menghubungkan file functions.php
require 'functions.php';
$isi  = query("SELECT * FROM mahasiswa ORDER BY id ASC");

//ambil data dari tabel mahasiswa


// ambil data dari $data
// mysqli_fetch_row() untuk mengambil data sebagai array numerik
// mysqli_fetch_assoc() untuk mengambil data sebagai array asosiatif
// mysqli_fetch_array() untuk mengambil data sebagai array numerik dan asosiatif
// mysqli_fetch_object() untuk mengambil data sebagai objek
// while($mhs = mysqli_fetch_assoc($data)){
    
//     var_dump($mhs);

// }
$i = 1;

// ketika tombol search ditekan
if(isset($_POST["search"])){
    $isi = cari($_POST["keyword"]);
};
?>

<!DOCTYPE html>
<html lang="en">
    <head>  
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        
    </head>
    <body>
        <h1>

        <a href="logout.php">Logout</a>
    </h1>
        <h1> Daftar Mahasiswa </h1>
        <a href="tambah.php">Tambah Data</a>
        <br><br>

    <!-- Form untuk mencari data -->
    <form action="" method = "post">
            <input type="text" name="keyword" placeholder="Search..." autofocus autocomplete="off" size="30" id = "keyword">
            <button type="submit" name ="search" id="cari">Search</button>
        </form>
        

<div id="container">
<table border ="1" cellpadding = "10" cellspacing = "0">
<tr>
    <th>No.</th>
    <th>Aksi</th>
    
    <th>NPM</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Jurusan</th>
</tr>

<?php foreach($isi as $mhs) : ?>
<tr>
    <td><?= $i ?></td>
    <td>
        <a href="ubah.php?id=<?= $mhs["id"]?>">ubah</a> /
        <a href="hapus.php?id=<?= $mhs["id"] ?>" onclick ="return confirm('Apakah anda yakin ingin menghapus data ini?')">hapus</a> </td>
        
</td>
<td>
    <?= $mhs["npm"] ?>
</td>
<td><?= $mhs["nama"] ?></td>
<td><?= $mhs["email"] ?></td>
<td><?= $mhs["jurusan"] ?></td>
</tr>
<?php $i++; ?>
<?php endforeach; ?>
</table>
</div>
<script src="js/script.js"></script>


</body>
</html>