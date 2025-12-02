<?php
include '../koneksi.php';

if (isset($_POST['simpan'])) {
    $id_siswa = $_POST['id_siswa'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $waktu = $_POST['waktu']; // Waktu saat ini
    $latitude = $_POST['latitude']; // Koordinat siswa
    $longitude = $_POST['longitude']; // Koordinat siswa
    $tanggalHariIni = date('Y-m-d'); // Format tanggal saja untuk pengecekan harian
    $status = "";

    // Tentukan koordinat sekolah
    $schoolLatitude = -6.975213; // Ganti dengan latitude sekolah
    $schoolLongitude = 108.468776;
	//$schoolLatitude = -7.007408
	//$schoolLongitude = 108.437260
    $allowedRadius = 100; // Radius yang diizinkan dalam meter

    // Fungsi untuk menghitung jarak berdasarkan koordinat
    function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $R = 6371e3; // Radius bumi dalam meter
        $toRad = function ($value) {
            return $value * pi() / 180;
        };

        $φ1 = $toRad($lat1);
        $φ2 = $toRad($lat2);
        $Δφ = $toRad($lat2 - $lat1);
        $Δλ = $toRad($lon2 - $lon1);

        $a = sin($Δφ / 2) * sin($Δφ / 2) +
            cos($φ1) * cos($φ2) * sin($Δλ / 2) * sin($Δλ / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $R * $c; // Jarak dalam meter
    }

    // Validasi lokasi siswa
    $distance = calculateDistance($latitude, $longitude, $schoolLatitude, $schoolLongitude);

    if ($distance > $allowedRadius) {
        echo "<script>alert('Anda berada di luar lingkungan sekolah. Jarak Anda: " . round($distance, 2) . " meter')</script>";
        echo "<script>window.location.href = \"../index.php?m=awal\"</script>";
        exit;
    }

    // Tentukan status absensi berdasarkan waktu
    $currentTime = new DateTime();
    $tepatWaktu = new DateTime('07:00:00');
    $batasTelat = new DateTime('07:30:00');

    if ($currentTime <= $tepatWaktu) {
        $status = "Tepat Waktu";
    } elseif ($currentTime > $tepatWaktu && $currentTime <= $batasTelat) {
        $status = "Telat";
    } else {
        $status = "Absensi Ditutup";
    }

    // Jika absensi ditutup, berikan pesan dan hentikan proses
    if ($status == "Absensi Ditutup") {
        echo "<script>alert('Maaf, absensi sudah ditutup!')</script>";
        echo "<script>window.location.href = \"../index.php?m=awal\"</script>";
        exit;
    }

    // Periksa apakah siswa sudah absen hari ini
    $checkQuery = "SELECT * FROM tb_absen 
                   WHERE id_siswa = '$id_siswa' 
                   AND DATE(waktu) = '$tanggalHariIni'";
    $checkResult = mysqli_query($koneksi, $checkQuery);

    if (mysqli_num_rows($checkResult) > 0) {
        // Jika sudah absen
        echo "<script>alert('Anda sudah absen hari ini!')</script>";
        echo "<script>window.location.href = \"../index.php?m=awal\"</script>";
        exit;
    }

    // Simpan data ke database jika belum absen
    $save = "INSERT INTO tb_absen (id_siswa, nama, kelas, waktu, status, latitude, longitude) 
             VALUES ('$id_siswa', '$nama', '$kelas', '$waktu', '$status', $latitude, $longitude)";
    $result = mysqli_query($koneksi, $save);

    // Cek apakah data berhasil disimpan
    if ($result) {
        echo "<script>alert('Absensi berhasil disimpan. Status: $status')</script>";
        echo "<script>window.location.href = \"../index.php?m=awal\"</script>";
    } else {
        echo "Maaf, terjadi kesalahan. Absensi gagal disimpan.";
    }
}
?>
