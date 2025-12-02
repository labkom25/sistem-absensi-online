<?php
session_start();
include_once "sesi_siswa.php";
$modul=(isset($_GET['m']))?$_GET['m']:"awal";
$jawal="Login siswa || SI siswa";
switch($modul){
    case 'awal': default: $aktif="Beranda"; $judul="Beranda $jawal"; include "awal.php"; break;
    case 'siswa': $aktif="siswa"; $judul="Modul siswa $jawal"; include "modul/siswa/index.php"; break;
    
   
}

?>
