<?php
$dbhost="localhost";
$dbuser="root";
$dbpass="";
$dbname="vishal";

$mysqli = new mysqli($dbhost,$dbuser,$dbpass,$dbname);
if($mysqli -> connect_error){
      printf("connection failed",$mysqli ->connect_error);
      exit();
}
printf("connect successfully.<br/>");
$sql ="update pathak set section='b' where sr_no=2";
if($mysqli->query($sql))
{
      printf("update data  succefully <br/>");
}
if($mysqli->errno)
{
      printf("table not update data<br/>".$mysqli->error);
}
?>


