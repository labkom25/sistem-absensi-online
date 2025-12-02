<?php
session_start();
error_reporting(0);
include 'koneksi.php';

//proses input
if (isset($_POST['ubahdata'])) {
  $id_siswa = $_POST['id_siswa'];
  $username = $_POST['username'];
  
  // Cek apakah password baru diinputkan atau tidak
  if (!empty($_POST['password'])) {
    $password = md5($_POST['password']); // Enkripsi password baru
  } else {
    // Jika tidak diubah, gunakan password lama
    $sql = "SELECT password FROM tb_siswa WHERE id_siswa = '$id_siswa'";
    $result = mysqli_query($koneksi, $sql);
    $row = mysqli_fetch_assoc($result);
    $password = $row['password']; // Ambil password lama dari database
  }
  
  $nama = $_POST['nama'];
  $tmp_tgl_lahir = $_POST['tmp_tgl_lahir'];
  $password = md5($_POST['password']); //
  $jenkel = $_POST['jenkel'];
  $kelas = $_POST['kelas'];

  if (isset($_POST['ubahfoto'])) { 
    $foto = $_FILES['inpfoto']['name'];
    $tmp = $_FILES['inpfoto']['tmp_name'];
    $fotobaru = date('dmYHis') . $foto;
    $path = "images/" . $fotobaru;

    if (move_uploaded_file($tmp, $path)) {
      $sql = "SELECT * FROM tb_siswa WHERE id_siswa = '$id_siswa'";
      $query = mysqli_query($koneksi, $sql);
      $hapus_f = mysqli_fetch_array($query);

      // Proses hapus gambar
      $file = "images/" . $hapus_f['foto'];
      unlink($file);

      // Proses update data ke database
      $sql_f = "UPDATE tb_siswa SET username='$username', nama='$nama',  jenkel='$jenkel', kelas='$kelas', foto='$fotobaru' WHERE id_siswa='$id_siswa'";
      $ubah = mysqli_query($koneksi, $sql_f);
      if ($ubah) {
        echo "<script>alert('Ubah Data Dengan ID Siswa = " . $id_siswa . " Berhasil')</script>";
        echo "<script>window.location.href = 'datasiswatkro.php'</script>";
      } else {
        echo "Terjadi kesalahan saat mencoba menyimpan data.";
      }
    } else {
      echo "Gambar gagal diupload.";
    }
  } else {
    // Hanya update data tanpa foto
    $sql_d = "UPDATE tb_siswa SET username='$username',  nama='$nama', jenkel='$jenkel', kelas='$kelas' WHERE id_siswa='$id_siswa'";
    $data = mysqli_query($koneksi, $sql_d);
    if ($data) {
      echo "<script>alert('Ubah Data Dengan ID Siswa = " . $id_siswa . " Berhasil')</script>";
      echo "<script>window.location.href = 'datasiswatkro.php'</script>";
    } else {
      echo "Terjadi kesalahan saat mencoba menyimpan data.";
    }
  }
}


?>
