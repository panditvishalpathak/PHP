<?php
$servername = "localhost";
$username = "root";
$password = "";

$con = mysqli_connect($servername,$username,$password);
if(mysqli_connect_errno()){
  echo"failed to connect";
  exit();
}
echo"connection success";
?>