<?php
session_start(); 
include 'koneksi.php';
if (isset($_POST['simpan'])) {
	
	$id_siswa = $_POST['id_siswa'];
	$username = $_POST['username'];
	$password = md5($_POST['password']);
	$nama = $_POST['nama'];
	$jenkel = $_POST['jenkel'];
	$kelas = $_POST['kelas'];


	//untuk gambar
	$foto     = $_FILES['foto']['name'];
	$tmp      = $_FILES['foto']['tmp_name'];
	$fotobaru = date('dmYHis').$foto;
	$path     = "images/".$fotobaru;
}

if (move_uploaded_file($tmp, $path)) {
	$sql = "SELECT * FROM tb_siswa WHERE id_siswa = '".$id_."'";
	$tambah = mysqli_query($koneksi, $sql);
}

if ($row = mysqli_fetch_row($tambah)) {
echo "<script>alert('Data Dengan NIS = ".$id_siswa." sudah ada') </script>";
		echo "<script>window.location.href = \"datasiswatkro.php\" </script>";

}

$query = "INSERT INTO tb_siswa set id_siswa='$id_siswa', username='$username', password='$password', nama='$nama', jenkel='$jenkel', kelas='$kelas', foto='$fotobaru'";
mysqli_query($koneksi, $query);

if ($query) {
	header("location: datasiswatkro.php");
}else{
	echo "gagal";
}

 ?>