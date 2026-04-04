// To find the Volume of a Cylinder
<html>
<head>
<title>PHP Program To find the Volume of a Cylinder</title>
</head>
<body>
<form method="post">
<table border="0">
<tr>
<td> <input type="text" name="num1" value="" placeholder="Enter the Radius of a Cylinder"/>
</td>
</tr>
<tr>
<td> <input type="text" name="num2" value="" placeholder="Enter the Height of a Cylinder"/>
</td>
</tr>
<tr>
<td> <input type="submit" name="submit" value="Submit"/>
</td>
</tr>
</table>
</form>
<?php
if(isset($_POST['submit']))
{
$r = $_POST['num1'];
$h = $_POST['num2'];
$pi = 3.14;
$volume = $pi * $r * $r * $h; //Formula for volume of a Cylinder
echo "Volume of a Cylinder is: ".$volume;
return 0;
}
?>
</body>
</html>
