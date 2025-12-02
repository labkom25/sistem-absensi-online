<head>
	 
</head>
<?php 
include 'koneksi.php';

$batas = 10;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman>1) ? ($halaman * $batas) - $batas : 0;

$previous = $halaman - 1;
$next = $halaman + 1;

$data = mysqli_query($koneksi, "SELECT * FROM tb_siswa");
$jumlah_data = mysqli_num_rows($data);
$total_halaman = ceil($jumlah_data / $batas);

$data_siswa = mysqli_query($koneksi, "SELECT * FROM tb_siswa WHERE kelas = 'X FARMASI' ORDER BY 'kelas' ASC LIMIT $halaman_awal, $batas");
$nomor = $halaman_awal+1;

if (isset($_GET['cari'])) {
	$cari = $_GET['cari'];
//
	$data = mysqli_query($koneksi, "SELECT * FROM tb_siswa WHERE nama LIKE '%".$cari."%'");
}else{
	$data = mysqli_query($koneksi, "SELECT * FROM tb_siswa");
}

while ($row=mysqli_fetch_array($data_siswa)) {

 ?>

  <tr>
                                         
                                                <td><?php echo $row['id_siswa']; ?></td>
                                                <td><?php echo $row['nama']; ?></td>
                                                <td><?php echo $row['username']; ?></td>
                                                <td><?php echo $row['jenkel']; ?></td>
                                                <td><?php echo $row['kelas']; ?></td>
                                                    <td><img src="images/<?php echo $row['foto'];?>" ></td>
                                                <td><a href="edit_datasiswatbsm.php?id_siswa=<?php echo $row['id_siswa']; ?>"><button class="btn btn-primary">Ubah</button></a>
                                                <a href="hapus.php?id_siswa=<?php echo $row['id_siswa']; ?>"><button class="btn btn-danger" onclick="return confirm('yakin ingin dihapus?');">Hapus</button></a></td>
  
                                            </tr>
                                        <?php } ?>

