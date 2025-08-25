<?php
session_start();


$koneksi = mysqli_connect("sql110.infinityfree.com","if0_39773502","Delvinjago12","if0_39773502_phpdasar");
require 'functions.php';


// ngecek cookie
if(isset($_COOKIE['key']) && isset($_COOKIE['value'])){
    $key = $_COOKIE['key'];
    $value = $_COOKIE['value'];

    // ambil username
    $result = mysqli_query($koneksi,"SELECif0_39773502_phpdasarT * FROM users WHERE id = '$key'");
    $row = mysqli_fetch_assoc($result);
    

    // ngecek cookie dan username
    if ($value === hash('sha256',$row['username'])){
        $_SESSION['login'] = true; 

    }
}


// ngecek session
if(isset($_SESSION["login"])){
    header("Location: index.php");
}


if (isset($_POST["login"]) ){
    $loginresult = login($_POST);
    if ($loginresult["status"]){

        // set session
        $_SESSION["login"]= true;
        header("location:index.php");
        
        
        // cek remember me
        if(isset($_POST["remember"])){
            // buat cookie

            setcookie('key',hash('sha256',$loginresult['id']),time()+60);
            setcookie('value',hash('sha256',$loginresult['username']),time()+60);
               
        }

    }else{
        echo "
        <script>
        alert('Username atau password salah')

        </script>
        "; 
        
        
    }
    
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<h1>Halaman Login</h1>
<form action="" method = "post">
<ul>
    <li>
        <label for="username">Username:</label>
        <input type="text" name="username" id="username">
    </li>
    <li>
        <label for="password">Password:</label>
        <input type="password" name="password" id="password">
    </li>
    <li>
    <label for="remember">Remember</label>
        <input type="checkbox" name="remember" id="remember">

    </li>
</ul>
<button type="submit" name ="login" >login</button>
</form>

</body>
</html>