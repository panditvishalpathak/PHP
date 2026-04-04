<?php
$conn=mysqli_connect("localhost","root","","pathak2")or die("connection failed");
$sql ="SELECT * FROM PATHAK2";
mysqli_query($conn,$sql) or die;
?>