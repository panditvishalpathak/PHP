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

$sql = "drop database gaurav ";
if($mysqli->query($sql)){
      printf("Drop databases successfully<br/>");
}

if($mysqli -> errno){
      printf("database not drop <br/>",$mysqli ->error);
}
?>