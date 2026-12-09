<?php

session_start();
require_once('connect/koneksi.php');
date_default_timezone_set('Asia/Jakarta');
if (isset($_SESSION['logged_in'])) {
    $user = $_SESSION['logged_in'];
    $level = $_SESSION['logged_level'];
    $query = "SELECT * FROM tb_users_detail WHERE username = '$user'";
    $result = mysqli_query($dbcon,$query) or die(mysqli_error($dbcon));
    $userRow = mysqli_fetch_array($result);   
} else { header('location:login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>MRP</title>

  <!-- Font Awesome -->
  <link rel="stylesheet" href="bootstrap/plugins/fontawesome-free/css/all.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="bootstrap/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="bootstrap/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="bootstrap/plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="bootstrap/dist/css/adminlte.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="bootstrap/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="bootstrap/plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="bootstrap/plugins/summernote/summernote-bs4.min.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper" class="easyui-accordion">

  <!-- Preloader -->
<!--   <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="bootstrap/dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
  </div> -->

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-grey navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="index.php" class="nav-link" style="font-weight: bold; color: blue">Home</a>
      </li>
      </ul>

      <span class="navbar-nav ml-auto" style="font-weight: bold; margin-top: -25px; font-size: 20px; width: 100%; justify-content: center;"> SELAMAT DATANG DI PERHITUNGAN MRP</span>
      
    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a class="nav-link" data-widget="control-sidebar" data-controlsidebar-slide="true" href="#" role="button" style="font-weight: bold; color: blue" onclick="logoutMenu()">LOGOUT</a>
      </li>
    </ul>
    <br>
  </nav>
      <span id='demo' style="font-weight: bold; font-size: 13px; width: 100%;right: -69%;position: absolute;"></span>
  <!-- /.navbar -->
  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index.php" class="brand-link">
      <img src="login/images/logo.jpg" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light" style="color: yellow;">PT.LEOCO</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                  <?php
                      $menu = $dbcon->prepare("SELECT username, nama_menu, id_menu, mn_insert,
                      mn_delete, mn_edit, mn_download,icon FROM tb_users_access a 
                      join tb_menu b on a.id_menu = b.kode_menu
                      where id_menu <> '' and b.parent = '-no parent-' 
                      and username = '$user'");
                      $menu -> execute();
                      $ada = $menu->get_result();
                      while ($r = $ada->fetch_object()){
                          $submenu = $dbcon->prepare("SELECT username, nama_menu, id_menu,
                          mn_insert, mn_delete, mn_edit, mn_download,link,parent 
                          FROM tb_users_access a 
                          join tb_menu b on a.id_menu = b.kode_menu
                          where b.parent <> '-no parent-' 
                          and username = '$user' and parent = '$r->id_menu'
                          and ( mn_insert = true or mn_delete = true or mn_edit = true 
                          or mn_download = true)");
                          $submenu -> execute();
                          $adasub = $submenu->get_result();
                          if ($adasub->num_rows > 0 ){
                              echo '
                              <li class="nav-item">
                                 <a href="#" class="nav-link">
                                 <i class="nav-icon fas '.trim($r->icon).'"></i>
                                 <p>'.$r->nama_menu.'</p></a>
                                 <ul class="nav nav-treeview">';
                                  while ($w = $adasub->fetch_object() ) { 
                                    echo '  
                                      <li class="nav-item">
                                          <a href="#" onclick=" moveMenu(\''.$w->link.'\', \''.$w->nama_menu.'\')" class="nav-link">
                                          <i class="far fa-circle nav-icon"></i>
                                          <p>'.$w->nama_menu.'</p></a>
                                      </li>';                                               
                                  }
                                  echo '
                                  </ul>
                              </li>';
                          }
                      }
                  ?>
                </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header" style="height: 55px; margin-top: 10px;">
      <div class="container-fluid" style="height: 40px; background-color: #66FFFF;">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 menu_name" style="color: blue;">Dashboard</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item active menu_name" style="font-weight: bold;">Dashboard</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <iframe src="" width="100%" height="520" frameBorder="0" id="frame_menu" ></iframe>
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="bootstrap/plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="bootstrap/plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Bootstrap 4 -->
<script src="bootstrap/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<script src="bootstrap/plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="bootstrap/plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<script src="bootstrap/plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="bootstrap/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob Chart -->
<script src="bootstrap/plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="bootstrap/plugins/moment/moment.min.js"></script>
<script src="bootstrap/plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="bootstrap/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="bootstrap/plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="bootstrap/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="bootstrap/dist/js/adminlte.js"></script>
<!-- AdminLTE for demo purposes -->
<!-- <script src="bootstrap/dist/js/demo.js"></script> -->
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="bootstrap/dist/js/bootstrap/pages/dashboard.js"></script>
<script type="text/javascript">

$(document).ready(function() {
  setInterval(function () { cekJam(); }, 1000);
});

function moveMenu(link,name = 'Dashboard') {
  $('#frame_menu').attr('src',link);
  $('.menu_name').html(name);
}

function logoutMenu() {
  $.ajax({
    url: "login_get.php",
    method: "POST",
    dataType: 'json',
    data:{act:'out'},
    success: function (result) {
      if (result.log) { window.location.reload(); }
    }
  });
}

function cekJam() {
  var n = new Date().toLocaleTimeString();
  var t = (n.substr(-2) == 'AM') ? 'pagi' :
    ((parseFloat(n.split(":")[0]) < 6) ? 'siang' : 'malam');
  var d = new Date();
  d.toLocaleString('id-ID');
  var yy = d.getFullYear(),
      mm = (d.getMonth() + 1).toString().padStart(2, '0'),
      dd = d.getDate().toString().padStart(2, '0'),
      hh = d.getHours().toString().padStart(2, '0'),
      mn = d.getMinutes().toString().padStart(2, '0'),
      ss = d.getSeconds().toString().padStart(2, '0');
  document.getElementById("demo").innerHTML = "Selamat "+t+" <b><?= htmlspecialchars($userRow['fullname'] ?? '', ENT_QUOTES, 'UTF-8') ?></b>, " + dd + '/' + mm + '/' + yy + ' ' + hh + ':' + mn + ':' + ss;
}

</script>
</body>
</html>
