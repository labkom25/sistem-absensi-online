<?php
// Koneksi ke database
$conn = new mysqli('localhost', 'root', '', 'db_menu');

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data menu utama dari database
$sql = "SELECT * FROM tb_menu";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<div class='menu-container'>";

    while($menu = $result->fetch_assoc()) {
        echo "<div class='menu-item'>";
        echo "<img src='" . $menu['gambar'] . "' alt='" . $menu['nama_menu'] . "'>";
        echo "<h3>" . $menu['nama_menu'] . "</h3>"; // Hanya menampilkan nama tanpa harga
        echo "<p>" . $menu['deskripsi'] . "</p>";

        // Ambil data sub-menu yang sesuai dengan menu utama
        $id_menu_utama = $menu['id'];
        $sql_detail = "SELECT * FROM menu_detail WHERE id_menu_utama = $id_menu_utama";
        $result_detail = $conn->query($sql_detail);

        if ($result_detail->num_rows > 0) {
            echo "<ul class='submenu'>";
            while($submenu = $result_detail->fetch_assoc()) {
                // Tampilkan nama dan harga sub-menu
                echo "<li>" . $submenu['nama_menu_detail'] . " - Rp " . number_format($submenu['harga_detail'], 0, ',', '.') . "</li>";
            }
            echo "</ul>";
        }

        echo "</div>";
    }

    echo "</div>";
} else {
    echo "Menu tidak tersedia.";
}

$conn->close();
?>