<html>
<body>
<form method="post">
<p>Enter any number</p>
<input type="text" name="number" />
<input type="submit" name="submit" />
</form>
<?php
if(isset($_POST['submit'])){
$number=$_POST['number'];
$sr=sqrt($number);

echo"Square root of $number is $sr</h2>";
}
?>
</body>
</html>