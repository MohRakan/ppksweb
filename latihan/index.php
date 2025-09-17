<?php
$koneksi = mysqli_connect("localhost","root","","latihan");

if (isset($_POST['simpan'])) {
  $nim_npm = mysqli_real_escape_string($koneksi, $_POST['nim_npm']);
  $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
  $angkatan = mysqli_real_escape_string($koneksi, $_POST['angkatan']);
  $jurusan = mysqli_real_escape_string($koneksi, $_POST['jurusan']);
  $jns_klmn = mysqli_real_escape_string($koneksi, $_POST['jns_klmn']);

  $simpan = mysqli_query($koneksi, "INSERT INTO data_mhs VALUES ('$nim_npm', '$nama', '$angkatan', '$jurusan', '$jns_klmn')");

  if ($simpan) {
    echo "<script>window.alert('Data Berhasil disimpan');
    window.location='index.php';</script>";
  } else {
    echo "<script>window.alert('Data gagal disimpan');
    window.location='index.php';</script>";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style.css">
<title>Latihan</title>
</head>
<body>
<center>
<div class="custom-shape-divider-top-1710082539">
    <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
        <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
    </svg>
</div>
</div>
    <div class="row">
        <div class="col-sm-2">
            <div class="center">
            <b>
    <h1>REGISTRASI MAHASISWA</h1>
</b>
    <form action="" method="post">
    <table>
        <tr>
             <td>
                Nim/Npm
             </td>
            <td>
            <input type="text" placeholder="Nim/Npm" name="nim_npm" required>
            </td>  
        </tr>
        <tr>
            <td>Nama Mahasiswa</td>
            <td>
                <input type="text" placeholder="Nama" name="nama" required>
             </td>
        </tr>
        <tr>
            <td>Angkatan</td>
            <td>
                <input type="number" maxlength="4" placeholder="Angkatan" name="angkatan" required>
            </td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td>
                <input type="radio" name="jns_klmn" value="Laki-laki" required>Laki-laki
                <input type="radio" name="jns_klmn" value="Perempuan" required>Perempuan
            </td>
        </tr>
        <tr>
            <td>Jurusan</td>
            <td>
                <input type="text" placeholder="Jurusan" name="jurusan" required>
            </td>
        </tr>
        <tr>
            <td>
                <input type="submit" name="simpan" value="Simpan Data" class="simpan">
            </td>
        </tr>
    </table>
    </form>
    <p class="my-3">Want to logout?
        <a href="logout.php">Logout</a>
    </p>
    
            </div>
        </div>
        <div class="col">
        </div>
    </div>
</center>
</body>
</html>