<?php
$servername="localhost";
$username="root";
$password="";
$databasename="vishal";

$conn =mysqli_connect($servername,$username,$password,$databasename);

if(!$conn){
      die("sorry we failed to create table".mysqli_connect_error());
}
else{
      echo"create table was succesful<br>";
}
$sql ="create table pathak (id int,name varchar(50),fname varchar(50))";
$result = mysqli_query($conn,$sql);

if($result){
      echo"the table was created succesfully!<br>";
}
else{
      echo"the table was not created succesfully because of this error".mysqli_error($conn);
      
}
?>



