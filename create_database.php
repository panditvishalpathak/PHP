<?php
$servername="localhost";
$username="root";
$password="";
$conn=mysqli_connect($servername,$username,$password);
$sql="CREATE DATABASE page";
mysqli_query($conn,$sql);
if(mysqli_connect_errno()){
      echo"failed to Database";
      exit();
}
echo"Database successful";
?>