<!DOCTYPE html>
<html>
<head>
    <title>Login Sederhana</title>
</head>
<body>

<?php

if(!isset($_POST['login']) && !isset($_POST['simpan'])){

?>

    <h2>Form Login</h2>

    <form method="post">

        Username :
        <input type="text" name="username">
        <br><br>

        Password :
        <input type="password" name="password">
        <br><br>

        <input type="submit" name="login" value="Login">

    </form>

<?php

}

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == "fadli" && $password == "12345"){

?>

        <h2>Form Biodata</h2>

        <form method="post" enctype="multipart/form-data">

            Nama :
            <input type="text" name="nama">
            <br><br>

            Jenis Kelamin :
            <select name="jk">
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
            <br><br>

            Hobi :
            <input type="checkbox" name="hobi[]" value="Membaca"> Membaca
            <input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga
            <input type="checkbox" name="hobi[]" value="Gaming"> Gaming
            <br><br>

            Alamat :
            <br>
            <textarea name="alamat" rows="4" cols="30"></textarea>
            <br><br>

            Upload Foto :
            <input type="file" name="foto">
            <br><br>

            <input type="submit" name="simpan" value="Simpan">

        </form>

<?php

    } else {

        echo "Username atau Password Salah";

    }
}

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];
    $jk = $_POST['jk'];
    $alamat = $_POST['alamat'];

    $hobi = "";
    if(isset($_POST['hobi'])){
        $hobi = implode(", ", $_POST['hobi']);
    }

    $namaFoto = $_FILES['foto']['name'];
    $tmpFoto = $_FILES['foto']['tmp_name'];

    move_uploaded_file($tmpFoto, "upload/".$namaFoto);

    echo "<h2>Hasil Biodata</h2>";

    echo "Nama : ".$nama."<br>";
    echo "Jenis Kelamin : ".$jk."<br>";
    echo "Hobi : ".$hobi."<br>";
    echo "Alamat : ".$alamat."<br><br>";

    echo "<img src='upload/".$namaFoto."' width='200'>";
}

?>

</body>
</html>