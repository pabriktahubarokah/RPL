<?php
session_start();
include('config/koneksi.php');

$username = $_POST['username'];
$password = $_POST['password'];

$q = mysqli_query($conn,"
    SELECT * FROM users
    WHERE username='$username'
    LIMIT 1
");

if(mysqli_num_rows($q)==0){
    die('❌ Username tidak ditemukan');
}

$user = mysqli_fetch_assoc($q);

if(!password_verify($password, $user['password'])){
    die('❌ Password salah');
}

$_SESSION['login']   = true;
$_SESSION['id_user'] = $user['id_user'];
$_SESSION['id_role'] = $user['id_role'];
$_SESSION['nama']    = $user['nama_user'];

switch ($user['id_role']) {
    case 2:
        header("Location: dashboard/tu/index.php"); break;
    case 3:
        header("Location: dashboard/waka/index.php"); break;
    case 4:
        header("Location: dashboard/bendahara/index.php"); break;
    case 5:
        header("Location: dashboard/kepsek/index.php"); break;
    default:
        die('Role tidak dikenali');
}
exit;
