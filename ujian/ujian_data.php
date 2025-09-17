<?php
$koneksi = mysqli_connect("localhost","root","","form1");


if (isset($_POST['simpan'])) {
    $name = mysqli_real_escape_string($koneksi, $_POST['name']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $mata_kuliah = mysqli_real_escape_string($koneksi, $_POST['mata_kuliah']);
  
    $simpan = mysqli_query($koneksi, "INSERT INTO isikandata VALUES ('$name', '$alamat', '$jenis_kelamin', '$mata_kuliah')");
  
    if ($simpan) {
      echo "<script>window.alert('Data Berhasil disimpan');
      window.location='ujian_data.php';</script>";
    } else {
      echo "<script>window.alert('Data gagal disimpan');
      window.location='ujian_data.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="ujian.css">
</head>
<body style="background-color: chartreuse; ">
<div class="bug">
    <div>
        <h1 class="text-center">DATA MAHASISWA</h1>
    </div>
    <div>
        <form action="" method="post">
            <div>
                <h5>Nama Mahasiswa</h5>
                <input class="input" type="text" placeholder="Nama" name="name" required>
            </div>
            <div>
                <h5>Alamat</h5>
                <input class="input" type="text" placeholder="Alamat" name="alamat" required>
            </div>
            <div>
                 <h5>Jenis Kelamin</h5>
                 <label class="btncheck">
                <input type="radio" name="jns_klmn" value="Laki-laki" required>
                Laki-laki</label>
                <label class="btncheck">
                <input type="radio" name="jns_klmn" value="Perempuan" required>
                Perempuan</label>
            </div>
            <div>
                <h5>Mata Kuliah</h5>
                <div>
                <label class="btncheck">
                    <input type="checkbox" id="vehicle1" name="mata_kuliah" value="Desain Web">
                        <span class="checkmark"></span>
                         Desain Web
                </label><br>
                <label class="btncheck">
                    <input type="checkbox" id="vehicle1" name="mata_kuliah" value="Analisis Perancangan Aplikasi">
                        <span class="checkmark"></span>
                        Analisis Perancangan Aplikasi
                </label><br>
                <label class="btncheck">
                    <input type="checkbox" id="vehicle1" name="mata_kuliah" value="Basis Data">
                        <span class="checkmark"></span>
                        Basis Data
                </label><br>
            </div>
            <div>
                <button class="" type="submit" id="btnlogin" name="simpan">Submit</button>
            </div>
        </form>
        <p style="font-size: 12px;" class="my-2 text-center">Want to logout?
            <a href="logout.php">Log Out</a>
</p>
    </div>
    </div>
</body>
</html>