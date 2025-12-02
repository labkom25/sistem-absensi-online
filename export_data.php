<?php
include 'koneksi.php';

if (isset($_POST['export_csv'])) {
    // Query untuk mengambil data absensi
    $query = "SELECT * FROM tb_absen";
    $result = mysqli_query($koneksi, $query);

    // Menyiapkan nama file CSV
    $filename = "absensi_" . date('Y-m-d') . ".csv";

    // Set header untuk file CSV
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    // Membuka file untuk output
    $output = fopen('php://output', 'w');
    
    // Menulis header kolom
    $columns = ['ID Siswa', 'Nama', 'Kelas', 'Waktu', 'Status'];
    fputcsv($output, $columns);

    // Menulis data baris per baris
    while ($row = mysqli_fetch_assoc($result)) {
        fputcsv($output, $row);
    }

    // Menutup file
    fclose($output);
    exit();
}
?>

<!-- Tombol untuk mengekspor -->
<form method="post">
    
</form>
