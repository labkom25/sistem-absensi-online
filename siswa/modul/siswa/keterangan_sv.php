<?php 

include 'koneksi.php';
if (isset($_POST['simpan'])) {
	
	$id = $_POST['id'];
	$id_siswa = $_POST['id_siswa'];
	$nama = $_POST['nama'];
	$kelas = $_POST['kelas'];
	$keterangan = $_POST['keterangan'];
	$alasan = $_POST['alasan'];
	$waktu = $_POST['waktu'];
	$bukti = $_FILES['bukti']['name'];
	$tmp = $_FILES['bukti']['tmp_name'];
	$buktibaru = date('dmYHis').$bukti;
	$path = "images/".$buktibaru;


}

if (move_uploaded_file($tmp, $path)) {
	$sql = "SELECT * FROM tb_keterangan WHERE id = '".$id."'";
	mysqli_query($koneksi, $sql);

}




$query = "INSERT INTO tb_keterangan SET id_siswa = '$id_siswa', nama='$nama',  keterangan='$keterangan',  kelas='$kelas', alasan='$alasan', waktu='$waktu', bukti='$buktibaru'";
mysqli_query($koneksi, $query);


if ($query) {
	echo "<script>alert('Anda sudah memberi keterangan') </script>";
	echo '<script>window.history.back()</script>';
}else{
	echo "gagal";
}

 ?>