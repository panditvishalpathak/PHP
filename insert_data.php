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
$id = 1;
$name ="bk";
$fname ="mr_ravikant";
$id = 2;
$name = "sumit sharma";
$fname="mr_ravikant sharma";
$id = 3;
$name="vishal";
$fname="mr_ravikant";
$sql = "insert into pathak1(id,name,fname)values(".$id.",'".$name."','".$fname."')";
if($mysqli->query($sql)){
      printf("Data inserted successfully<br/>");
}

if($mysqli -> errno){
      printf("data not inserted <br/>",$mysqli ->error);
}
?>