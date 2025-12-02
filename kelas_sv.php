<?php 
include 'koneksi.php';
if (isset($_POST['simpan'])) {
	$kelas = $_POST['kelas'];

}

$save = "INSERT INTO tb_kelas SET kelas='$kelas'";
mysqli_query($koneksi, $save);

if ($save) {
	header("location: datakelas.php");
}else{
	echo "gagal disimpan";
}

 ?>