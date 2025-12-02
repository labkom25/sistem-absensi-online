<?php
session_start();
error_reporting(0);
include 'koneksi.php';

//proses input
if (isset($_POST['ubahdata'])) {
  $id = $_POST['id'];
  $kelas = $_POST['kelas'];


      // Proses ubah data ke Database
      $sql_f = "UPDATE tb_kelas set kelas='$kelas' WHERE id='$id'";
      $ubah  = mysqli_query($koneksi, $sql_f);
      if($ubah){
        echo "<script>alert('Ubah Data Dengan ID Kelas = ".$id." Berhasil') </script>";
        echo "<script>window.location.href = \"datakelas.php\" </script>";
      } else {
        $sql    = "SELECT * FROM tb_kelas WHERE id = '".$id."' ";
        $query  = mysqli_query($koneksi, $sql);
        while ($row = mysqli_fetch_array($query)) {
          echo "Maaf, Terjadi kesalahan saat mencoba untuk menyimpan data ke database.";
          echo "<br><a href=\"edit_kelas.php?id=".$row['id']."\"> Kembali Ke From ! </a>";
        }
      }
    } //akhir move upload file
  //akhir ubah foto
 else { //hanya untuk mengubah data
   $sql_d   = "UPDATE tb_kelas set kelas='$kelas' WHERE id='$id'";
   $data    = mysqli_query($koneksi, $sql_d);
   if ($data) {
     echo "<script>alert('Ubah Data Kelas = ".$id." Berhasil') </script>";
     echo "<script>window.location.href = \"datakelas.php\" </script>";
   } else {
     $sql   = "SELECT * FROM tb_kelas WHERE id = '".$id."' ";
     $query = mysqli_query($koneksi, $sql);
     while ($row = mysqli_fetch_array($query)) {
       echo "Maaf, Terjadi kesalahan saat mencoba untuk menyimpan data ke database.";
       echo "<br><a href=\"edit_datakelas.php?id=".$row['id']."\"> Kembali Ke From ! </a>";
     }
   }
 } //akhir untuk mengubah data


?>
