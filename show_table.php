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

$sql = "show tables 
AS K;\]  ";
if($mysqli->query($sql)){
      printf("Drop table successfully<br/>");
}

if($mysqli -> errno){
      printf("table not drop <br/>",$mysqli ->error);
}
?>