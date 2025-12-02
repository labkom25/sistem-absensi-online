<?php 
include 'koneksi.php';
session_start();

$id = $_GET['id_siswa'];
$sql = "SELECT *  FROM tb_siswa WHERE id_siswa = '$id'";
$query = mysqli_query($koneksi, $sql);
$hapus_f = mysqli_fetch_array($query);

//proses hapus gambar
$file = "images/".$hapus_f['foto'];
unlink($file);

$sql_h = "DELETE FROM tb_siswa WHERE id_siswa = '$id' ";
$hapus = mysqli_query($koneksi, $sql_h);

if ($hapus) {
         
         header("location: datasiswa.php");
} else {
  echo "Gagal Dihapus";
}

 ?>

