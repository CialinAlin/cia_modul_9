<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form enctype="multipart/form-data" action="simpan.php" method="post">
        Nama : <input type="text" name="Nama"> <br><br>
        tempat lahir: <input type="text" name="Tempat"> <br><br>
        Tanggal lahir: <input type="date" name="tgl"> <br><br>
        Jenis Kelamin: <br>
         <input type="radio" name="jk" value="Laki-laki">Laki-laki <br>
          <input type="radio" name="jk" value="Perempuan">Perempuan <br>
          agama :
            <select name="agama" id="">
                <option value="islam">islam</option>>
                <option value="Kristen">Kristen</option>
                <option value="Budha">Budha</option>
            </select><br><br>
            alamat : <textarea name="alamat" id=""></textarea><br><br>
            Hobi : <br>
            <input type="checkbox" name="Hobi1" id="" value="berenang">Berenang <br>
            <input type="checkbox" name="Hobi2" id="" value="berlari">Berlari <br>
            <input type="checkbox" name="Hobi3" id="" value="memancing">Memancing <br>
            <input type="checkbox" name="Hobi4" id="" value="lainnya">Lainnya <br><br>
            Masukkan foto : <input type="file" name="file"><br><br>

            <input type="submit" value="Send">
    </form>
</body>
</html>