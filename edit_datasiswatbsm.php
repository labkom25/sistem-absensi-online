<?php
error_reporting(0); 
require_once("koneksi.php");
session_start();
 ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Idiot-->
     <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <!-- Idiot-->
    <!-- Required meta tags-->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="au theme template">
    <meta name="author" content="Hau Nguyen">
    <meta name="keywords" content="au theme template">

    <!-- Title Page-->
    <title>Data Siswa</title>
    <link rel="icon" href="img/dosq.jpg" type="image/png">
    <!-- Fontfaces CSS-->
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css" media="all">
    <link href="css/font-face.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-5/css/fontawesome-all.min.css" rel="stylesheet" media="all">
    <link href="vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">

    <!-- Bootstrap CSS-->
    <link href="vendor/bootstrap-4.1/bootstrap.min.css" rel="stylesheet" media="all">

    <!-- Vendor CSS-->
    <link href="vendor/animsition/animsition.min.css" rel="stylesheet" media="all">
    <link href="vendor/bootstrap-progressbar/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet" media="all">
    <link href="vendor/wow/animate.css" rel="stylesheet" media="all">
    <link href="vendor/css-hamburgers/hamburgers.min.css" rel="stylesheet" media="all">
    <link href="vendor/slick/slick.css" rel="stylesheet" media="all">
    <link href="vendor/select2/select2.min.css" rel="stylesheet" media="all">
    <link href="vendor/perfect-scrollbar/perfect-scrollbar.css" rel="stylesheet" media="all">

    <!-- Main CSS-->
    <link href="css/theme.css" rel="stylesheet" media="all">
    <!-- Script -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <!-- end script-->
</head>

<body class="animsition">
      <?php 
    session_start();
    if (!isset($_SESSION['username'])) {
        header("location: index.php");
    }else {
        $username = $_SESSION['username'];  
    }

 ?>
    <div class="page-wrapper">
        <!-- HEADER MOBILE-->
        <header class="header-mobile d-block d-lg-none">
            <div class="header-mobile__bar">
                <div class="container-fluid">
                    <div class="header-mobile-inner">
                        <a class="logo" href="index.html">
                            <img src="images/icon/logo.png" alt="CoolAdmin" />
                        </a>
                        <button class="hamburger hamburger--slider" type="button">
                            <span class="hamburger-box">
                                <span class="hamburger-inner"></span>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
            <nav class="navbar-mobile">
                <div class="container-fluid">
                   <ul class="navbar-mobile__list list-unstyled">
                        <li class="has-sub">
                            <a class="js-arrow" href="admin2.php">
                                <i class="fas fa-tachometer-alt"></i>Beranda</a>
                            <ul class="navbar-mobile-sub__list list-unstyled js-sub-list">
                                
                            </ul>
                        </li>
                        <li>
                            <a href="datasiswa.php">
                                <i class="fas fa-chart-bar"></i>Data Siswa X RPL</a>
                        </li>
                        <li>
                            <a href="datasiswatbsm.php">
                                <i class="fas fa-chart-bar"></i>Data Siswa X TBSM</a>
                        </li>
                        <li>
                            <a href="datasiswatkro.php">
                                <i class="fas fa-chart-bar"></i>Data Siswa X TKRO</a>
                        </li>
                        <li>
                            <a href="datasiswatkj.php">
                                <i class="fas fa-chart-bar"></i>Data Siswa X TKJ</a>
                        </li>
                        <li>
                            <a href="datasiswafar.php">
                                <i class="fas fa-chart-bar"></i>Data Siswa X FARMASI</a>
                        </li>
                        <li>
                            <a href="dataguru.php">
                                <i class="fas fa-table"></i>Data Guru</a>
                        </li>
                        <li>
                            <a href="datakelas.php">
                                <i class="far fa-check-square"></i>Kelas</a>
                        </li>
                        <li>
                            <a href="data_absen.php">
                                <i class="fas fa-calendar-alt"></i>Data Absen</a>
                        </li>
                       <li>
                            <a href="data_keterangan.php">
                                <i class="fas fa-table"></i>data Keterangan
                            </a>
                        </li>
                       
                       
                    </ul>
                </div>
            </nav>
        </header>
        <!-- END HEADER MOBILE-->

        <!-- MENU SIDEBAR-->
        <aside class="menu-sidebar d-none d-lg-block">
            <div class="logo">
                <a href="#">
                    <h2>Admin</h2>
                </a>
            </div>
            <div class="menu-sidebar__content js-scrollbar1">
                <nav class="navbar-sidebar">
                    <ul class="list-unstyled navbar__list">
                        <li>
                            <a class="js-arrow" href="admin2.php">
                                <i class="fas fa-tachometer-alt"></i>Beranda</a>
                          
                        </li>
                        <li>
                            <a href="datasiswa.php">
                                <i class="fas fa-chart-bar"></i>Data Siswa X RPL</a>
                        </li>
                        <li class="active">
                            <a href="datasiswatbsm.php">
                                <i class="fas fa-chart-bar"></i>Data Siswa X TBSM</a>
                        </li>
                        <li>
                            <a href="datasiswatkro.php">
                                <i class="fas fa-chart-bar"></i>Data Siswa X TKRO</a>
                        </li>
                        <li>
                            <a href="datasiswatkj.php">
                                <i class="fas fa-chart-bar"></i>Data Siswa X TKJ</a>
                        </li>
                        <li>
                            <a href="datasiswafar.php">
                                <i class="fas fa-chart-bar"></i>Data Siswa X FARMASI</a>
                        </li>
                        <li>
                            <a href="dataguru.php">
                                <i class="fas fa-table"></i>Data Guru</a>
                        </li>
                        <li>
                            <a href="datakelas.php">
                                <i class="far fa-check-square"></i>Kelas</a>
                        </li>
                        <li>
                            <a href="data_absen.php">
                                <i class="fas fa-calendar-alt"></i>Data Absen</a>
                        </li>
                        <li>
                            <a href="data_keterangan.php">
                                <i class="fas fa-map-marker-alt"></i>Data Keterangan</a>
                        </li>
                        <!--<li>
                            <a href="map.html">
                                <i class="fas fa-map-marker-alt"></i>Maps</a>
                        </li>
                        <li class="has-sub">
                            <a class="js-arrow" href="#">
                                <i class="fas fa-copy"></i>Pages</a>
                            <ul class="list-unstyled navbar__sub-list js-sub-list">
                                <li>
                                    <a href="login.html">Login</a>
                                </li>
                                <li>
                                    <a href="register.html">Register</a>
                                </li>
                                <li>
                                    <a href="forget-pass.html">Forget Password</a>
                                </li>
                            </ul>
                        </li>
                        <li class="has-sub">
                            <a class="js-arrow" href="#">
                                <i class="fas fa-desktop"></i>UI Elements</a>
                            <ul class="list-unstyled navbar__sub-list js-sub-list">
                                <li>
                                    <a href="button.html">Button</a>
                                </li>
                                <li>
                                    <a href="badge.html">Badges</a>
                                </li>
                                <li>
                                    <a href="tab.html">Tabs</a>
                                </li>
                                <li>
                                    <a href="card.html">Cards</a>
                                </li>
                                <li>
                                    <a href="alert.html">Alerts</a>
                                </li>
                                <li>
                                    <a href="progress-bar.html">Progress Bars</a>
                                </li>
                                <li>
                                    <a href="modal.html">Modals</a>
                                </li>
                                <li>
                                    <a href="switch.html">Switchs</a>
                                </li>
                                <li>
                                    <a href="grid.html">Grids</a>
                                </li>
                                <li>
                                    <a href="fontawesome.html">Fontawesome Icon</a>
                                </li>
                                <li>
                                    <a href="typo.html">Typography</a>
                                </li>
                            </ul>
                        </li>-->
                        <li>
                            <a href="logout.php">Logout</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>
        <!-- END MENU SIDEBAR-->

        <!-- PAGE CONTAINER-->
        <div class="page-container">
            <!-- HEADER DESKTOP-->
            <header class="header-desktop">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                        <div class="header-wrap">
                           
                                </button>
                            </form>
                            <div class="header-button">
                                
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <?php 
	include 'koneksi.php';
	$id = $_GET['id_siswa'];
	$data = mysqli_query($koneksi, "SELECT * FROM tb_siswa WHERE id_siswa = '$id'");
    while ($d = mysqli_fetch_array($data)) {
      
    
 ?>
            <div class="main-content">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                        <div class="row">
                           <div class="table-responsive table--no-card m-b-30">
                            <form action="proedit_siswatbsm.php" enctype="multipart/form-data" method="post">
                                <div class="form-group">
                                <table class="table table-borderless table-striped table-earning" >
                                        
                                        <tbody>
                                            <tr>
                                           
                                                <td>NIDN</td>
                                                <td>
                                                
                                                <input type="text" class="form-control" maxlength="10" required="" name="id_siswa" autocomplete="off" size="25px" maxlength="25px" value="<?php echo $d['id_siswa'];?>">    
                                                
                                            </td>
                                            </tr>
                                            <tr>
                                                <td>Username</td>
                                                <td><input type="text" class="form-control" required="" name="username" autocomplete="off" value="<?php echo $d['username'];?>"></td>
                                            </tr>
                                            <tr>
                                                <td>Password</td>
                                                <td><input type="password" class="form-control" required="" name="password" autocomplete="off" value="<?php echo $d['password'];?>"></td>
                                            </tr>
                                            <tr>
                                                <td>Nama</td>
                                                <td><input type="text" class="form-control" required="" name="nama" autocomplete="off" value="<?php echo $d['nama'];?>"></td>
                                            </tr>
                                      
                                            <tr>
                                                <td>Jenis Kelamin</td>
                                                <td>
                                                <select class="form-control" required="" name="jenkel">
                                                <option><?php echo $d['jenkel']; ?></option>
                                                    <option>Laki-laki</option>
                                                    <option>Perempuan</option>
                                                </select>
                                                </td>
                                            </tr>
                
                                            <tr>
                                                <td>Kelas</td>
                                                <td>
                                                <select class="form-control" name="kelas" required="">
                                                <?php 

                                                include 'koneksi.php';

                                                $sql = "SELECT kelas FROM tb_kelas";

                                                $hasil = mysqli_query($koneksi, $sql);

                                                

                                                while ($data = mysqli_fetch_array($hasil)) {
                                                    
                                                
                                                

                                                 ?>
                                                <option <?php if($d['kelas']==$data['nama']){
                                                    ?> selected="selected"<?php } ?>><?php echo $d['kelas'];?></option>
                                                    
                                                <option ><?php echo $data['kelas']; ?></option>
                                                <?php } ?>
                                                   
                                                </select>
                                            </td>
                                            </tr>
                                            <tr>
                                                
                                                <td>Foto</td>
                                                <td>
                                                <?php 
            if ($d['foto']!=''){
                          echo "<img src=\"images/$d[foto]\" height=150 />";  
                        }
                        else{
                          echo "tidak ada gambar";
                        }
   ?> 
                                                   
                    <br>
                    <input type="checkbox" name="ubahfoto" value="true"> Ceklis jika ingin mengubah foto !
                    <br>
                    <input type="file" name="inpfoto">
                                              

  

                                            </td>
                                                
                                            </tr>
                                                    
                                            <tr>
                                                <td><button type="submit" class="btn btn-primary" name="ubahdata">Ubah Data</button></td>
                                    
                                            </tr>
                                            
                                      </tbody>
                                    </table>
                                        </div>
                            </form>
                                    
                                </div>    
                        </div>
                        <?php } ?>
                            <div class="row">
                            <div class="col-lg-6">
                            </div>
                            <div class="col-lg-6">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                            </div>
                        </div>
                        <div class="row m-t-30">
                            <div class="col-md-12">
                            </div>
                        </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Jquery JS-->
    <script src="vendor/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap JS-->
    <script src="vendor/bootstrap-4.1/popper.min.js"></script>
    <script src="vendor/bootstrap-4.1/bootstrap.min.js"></script>
    <!-- Vendor JS       -->
    <script src="vendor/slick/slick.min.js">
    </script>
    <script src="vendor/wow/wow.min.js"></script>
    <script src="vendor/animsition/animsition.min.js"></script>
    <script src="vendor/bootstrap-progressbar/bootstrap-progressbar.min.js">
    </script>
    <script src="vendor/counter-up/jquery.waypoints.min.js"></script>
    <script src="vendor/counter-up/jquery.counterup.min.js">
    </script>
    <script src="vendor/circle-progress/circle-progress.min.js"></script>
    <script src="vendor/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="vendor/chartjs/Chart.bundle.min.js"></script>
    <script src="vendor/select2/select2.min.js">
    </script>

    <!-- Main JS-->
    <script src="js/main.js"></script>

</body>

</html>