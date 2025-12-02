<head>
	 
</head>
<?php 
include 'koneksi.php';

$batas = 10;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman>1) ? ($halaman * $batas) - $batas : 0;

$previous = $halaman - 1;
$next = $halaman + 1;

$data = mysqli_query($koneksi, "SELECT * FROM tb_kelas");
$jumlah_data = mysqli_num_rows($data);
$total_halaman = ceil($jumlah_data / $batas);

$data_kelas = mysqli_query($koneksi, "SELECT * FROM tb_kelas LIMIT $halaman_awal, $batas");
$nomor = $halaman_awal+1;

if (isset($_GET['cari'])) {
	$cari = $_GET['cari'];

	$data = mysqli_query($koneksi, "SELECT * FROM tb_kelas WHERE kelas LIKE '%".$cari."%'");
}else{
	$data = mysqli_query($koneksi, "SELECT * FROM tb_kelas");
}

while ($row=mysqli_fetch_array($data_kelas)) {

 ?>

  <tr>
                                         
                                    <td><?php echo $no++;?></td>
                                                <td><?php echo $row['kelas']; ?></td>
                                                <td><a href="edit_datakelas.php?id=<?php echo $row['id']; ?>"><button class="btn btn-primary">Ubah</button></a>
                                                <a href="hapus_kelas.php?id=<?php echo $row['id']; ?>"><button class="btn btn-danger" onclick="return confirm('yakin ingin dihapus?');">Hapus</button></a></td>
  
                                            </tr>
                                        <?php } ?>

