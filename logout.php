<?php 
session_start();
$_SESSION = [];
session_unset();
session_destroy();


// ngilangin cookie
setcookie('key','',time()- 3600);
setcookie('value','',time()- 3600);


header("Location:login.php")
?>