<?php
$con = mysqli_connect('localhost','root','','db_web');
if(!$con){
    echo "Koneksi gagal";
}else{
    echo "Koneksi Berhasil";
} 
?>