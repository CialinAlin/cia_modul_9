<?php
$nama = $_POST["Nama"];
$tempat = $_POST["Tempat"];
$tgl = $_POST["tgl"];
$jk = $_POST["jk"];
$agama = $_POST["agama"];
$alamat = $_POST["alamat"];
$dir = "image/";
$upload = $dir . $_FILES['file']['name'];

if (is_uploaded_file($_FILES['file']['tmp_name'])) {

    $kirim = move_uploaded_file($_FILES['file']['tmp_name'], $upload);

    if ($kirim) {
        echo "File berhasil di upload ke folder <b>$upload</b><br><br>";
    } else {
        echo "File gagal di upload <br>";
    }

} else {
    echo "Tidak ada file yang diupload <br>";
}

echo "Nama :".$nama."<br>";
echo "Tempat Lahir :".$tempat."<br>";
echo "Tanggal lahir :".$tgl."<br>";
echo "Jenis Kelamin :".$jk."<br>";
echo "Agama :".$agama."<br>";
echo "Alamat :".$alamat."<br>";
echo "Hobi : <br>";
if(isset($_POST["Hobi1"])){
    echo "- ".$_POST["Hobi1"]."<br>";}
if(isset($_POST["Hobi2"])){
     echo "- ".$_POST["Hobi2"]."<br>";}
if(isset($_POST["Hobi3"])){
    echo "- ".$_POST["Hobi3"]."<br>";}
if(isset($_POST["Hobi4"])){
    echo "- ".$_POST["Hobi4"]."<br>";}
echo "foto :<br><img src='$upload' width='200'>";

?>