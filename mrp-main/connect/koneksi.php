<?php
  date_default_timezone_set("Asia/Jakarta");	
  mysqli_report(MYSQLI_REPORT_OFF);
  $servername = "localhost";
  $database = "mrp";
  $username = "mrp";
  $password = "c2HFeEDe2WL6N8SR";
  $dbcon = mysqli_connect($servername,$username,$password,$database);

  // if(mysqli_connect_errno()){ die(mysqli_connect_errno()); }
  if(mysqli_connect_errno()){ die("koneksi error");}


?>