<?php
session_start();

if(isset($_SESSION['pesan'])){
    echo $_SESSION['pesan'];

    unset($_SESSION['pesan']);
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

    <h2>Data User</h2>
    <a href="tambah_data.php">Tambah Data</a>
    <table border="1">
        <tr>
            <td>id user</td>
            <td>nama</td>
            <td>password</td>
            <td>aksi</td>
        </tr>

        <?php
        include('koneksi.php');
        mysqli_select_db($conn, "db_web");
        $sql = "SELECT * FROM user";
        $query = mysqli_query($conn, $sql);
        while($data = mysqli_fetch_array($query)){
        ?>
        <tr>
             <td><? $data['idUser']</td>
             <td><? $data['nama']</td>
             <td><? $data['pass']</td>
             <td><? delete | edit </td>
             </tr>

            <?php};?>
</table>
        </tr>
        </body>
        </html>
