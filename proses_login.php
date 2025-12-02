<?php 
  session_start();
  require_once("koneksi.php");
  $username = $_POST['username'];
  $password = $_POST['password'];
  $sql = "SELECT * FROM tb_guru WHERE username='$username'";
  $query = $koneksi->query($sql);
  $hasil = $query->fetch_assoc();
  $sql2 = "SELECT * FROM tb_admin WHERE username='$username'";
  $query2 = $koneksi->query($sql2);
  $hasil2 = $query2->fetch_assoc();

  if ($query->num_rows == 0) {
    echo "<div align='center'>username belum terdaftar! <a href='login.php'>back</a></div>";
  }else{
    if ($password <> $hasil['password']) {
      echo "<div align='center'>password salah! <a href='login.php'>back</a></div>";
    }else{
      $_SESSION['username'] = $hasil['username'];
       header('location:guru.php');
    }
  }
  if ($query2->num_rows == 0) {
    echo "<div align='center'>username belum terdaftar! <a href='login.php'>back</a></div>";
  }else{
    if ($password <> $hasil2['password']) {
      echo "<div align='center'>password salah! <a href='login.php'>back</a></div>";
    }else{
      $_SESSION['username'] = $hasil2['username'];
       header('location:admin2.php');
    }
  }
  

 ?>