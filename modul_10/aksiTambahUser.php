<?php
session_start();

include('koneksi.php');

$id   = $_POST['id_User'];
$nama = $_POST['username'];
$pass = $_POST['pass'];

$sql = "INSERT INTO user(id,nama,pass) value ('$id', '$nama', '$pass')";

$query = mysqli_query($conn, $sql);

if(!$query){
    $_SESSION['pesan'] = "data gagal disimpan!";
}else{
    $_SESSION['pesan'] = "data berhasil disimpan!";
}

header("location: tampilUser.php");
?>