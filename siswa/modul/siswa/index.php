<?php

include_once "sesi_siswa.php";

$modul=(isset($_GET['s']))?$_GET['s']:"awal";
switch($modul){
	case 'awal': default: include "modul/siswa/title.php"; break;
	case 'profil': include 'modul/siswa/profil.php'; break;
	case 'edit': include 'modul/siswa/edit.php'; break;
	case 'update': include 'modul/siswa/update.php'; break;
	case 'index': include 'awal.php';
}
?>
