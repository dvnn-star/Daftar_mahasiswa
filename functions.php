<?php

// Koneksi ke database
$koneksi = mysqli_connect("sql110.infinityfree.com","if0_39773502","Delvinjago12","if0_39773502_phpdasar");




function query($query){
    global $koneksi;
    $result = mysqli_query($koneksi, $query);
    $rows = [];
    while($row = mysqli_fetch_assoc($result)){
        $rows[] = $row;
    
    }
    return $rows;
}

function tambah($data){
    global $koneksi;
       // ambil data dari tiap elemen dalam form
    $nama = htmlspecialchars($data["nama"]);
    $npm = htmlspecialchars($data["npm"]);
    $email = htmlspecialchars($data["email"]);
    $jurusan = htmlspecialchars($data["jurusan"]);
    upload();
    $query = "INSERT INTO mahasiswa VALUES
    (Default, '$nama', '$npm', '$email', '$jurusan')";
    mysqli_query($koneksi,$query);
    return mysqli_affected_rows($koneksi);
}
function hapus($id){
    global $koneksi;
    mysqli_query($koneksi,"DELETE FROM mahasiswa WHERE id = $id");
    return mysqli_affected_rows($koneksi);
}
//query insert data
function ubah($data){
    global $koneksi;
    // ambil data dari tiap elemen dalam form
    $id = $data["id"];
    $npm = htmlspecialchars($data["npm"]);
    $nama = htmlspecialchars($data["nama"]);
    $email = htmlspecialchars($data["email"]);
    $jurusan = htmlspecialchars($data["jurusan"]);
    $query = "UPDATE mahasiswa SET 
     npm = '$npm',
     nama = '$nama',
     email = '$email',
     jurusan = '$jurusan'
    WHERE id = '$id'";
     mysqli_query($koneksi,$query);
     return mysqli_affected_rows($koneksi);


    //  menggunakan prepared statement untuk keamanan
    // $query = "UPDATE mahasiswa SET 
    //  npm = ?,
    //  nama = ?,
    //  email = ?,
    //  jurusan = ?
    //  WHERE id = ?";

    //  $stmt = mysqli_prepare($koneksi,$query);
    //  mysqli_stmt_bind_param("ssssi", $npm, $nama, $email, $jurusan, $id);
    //  mysqli_stmt_execute($stmt);
    //  $rows = mysqli_stmt_affected_rows($stmt);
    //  mysqli_stmt_close($stmt);
    //  return $rows;   
}


// fungsi untuk mencari data
// Like untuk  mencari kesamaan data yang mirip dengan keyword di mysql
function cari($keyword){
    $query = "SELECT * FROM mahasiswa WHERE
    nama LIKE '%$keyword%'
    OR NPM LIKE '%$keyword%'
    OR email LIKE '%$keyword%'
    OR jurusan LIKE '%$keyword%'";
    return query($query);
};



function upload(){
    $namafile = $_FILES['gambar']['name'];
    $ukuranfile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpname = $_FILES['gambar']['tmp_name'];
    
    
    // cek apakah tidak ada gambar yang diupload
    // errorr === 4 itu artinya tidak ada file yang diupload
    if($error === 4){
        echo "<script>
        alert('Pilih gambar terlebih dahulu!');
        </script>";
        return false;
    }

    // cek apakah yang diupload adalah gambar
    $ekstensivalid = ['jpg', 'jpeg', 'png'];

    // explode untuk memecah string menjadi array
    $ekstensigambar = explode('.',$namafile);
    // contoh ['gambar', 'jpg']

    $ekstensigambar = strtolower(end($ekstensigambar));

    if (!in_array($ekstensigambar,$ekstensivalid)) {
        echo "<script>
        alert('Yang anda upload bukan gambar!');
        </script>";
        return false;
    }

    // cek jika ukuran file terlalu besar
    if ($ukuranfile > 1000000){
        echo "<script>
        alert('Ukuran gambar terlalu besar!');
        </script>";
        return false;
    }

    // lolos pengecekan, gambar siap diupload
    // generate nama gambar baru agar tidak bentrok
    $namafilebaru =uniqid();
    $namafilebaru .= '.';
    $namafilebaru .= $ekstensigambar;
    move_uploaded_file($tmpname,'img/'. $namafilebaru);
    return $namafilebaru;

}
function registrasi($data){
    global $koneksi;
    // stripslashes untuk membersihkan seperti backslash ```
    $username = strtolower(stripslashes($data["username"]));
    $password =mysqli_real_escape_string( $koneksi,$data["password"]);
    $password2 =mysqli_real_escape_string($koneksi, $data["password2"]);


    // cek username sudah ada atau belum
    $cek = "SELECT username FROM users WHERE username = '$username'";
    $e = mysqli_query($koneksi,$cek);
    
    if(mysqli_fetch_assoc($e)){
        echo "
        <script>
        alert('cari username lain')

        </script>
        ";
        return false;
    }



    
    // cek konfirmasi password sama dengan password 
    if($password !== $password2){
        echo "
        <script>
        alert('password harus sama')

        </script>
        ";
        return false;
    }



    // enkripsi password
    $password = password_hash($password,PASSWORD_DEFAULT);
    
    

    // tambahkan data baru ke data base
    $query = "INSERT INTO users VALUES
    (NULL,'$username','$password')";
    mysqli_query($koneksi,$query);
    return mysqli_affected_rows($koneksi);


}


function login($data){
    global $koneksi;
    $username = $data["username"];
    $password = $data["password"];

    $query = "SELECT * FROM users WHERE username = '$username'";
    $t = mysqli_query($koneksi,$query);
    $isi = mysqli_fetch_assoc($t);
  
    

    // cocokkin inputan dengan yang ada di data base
    if($username === $isi["username"] && password_verify($password,$isi["password"])){
        return [
        "status" => true ,
        "id" => $isi["id"],
        "pass" => $isi["username"]
    ];
    }else {  
        return false;
    }

}
?>