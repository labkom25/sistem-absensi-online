<?php 
include '../koneksi.php';

$id = $_GET['id'];

$sql_h = "DELETE FROM tb_guru WHERE id = '$id'";
$query = mysqli_query($koneksi, $sql_h);

if ($query) {
	header("location: ../dataguru.php");
}else{
	echo "gagal dihapus";
}
 ?>

