
<html>
<body>
<form method="post" action="">
 <input type="text" name="num" placeholder="Enter Any Number">
 <input type="submit" name="sub" value="calculate">

</form>

</body>
</html>
 <?php
    if(isset($_POST['sub']))
	{
	  $NUM=$_POST['num'];
	  if($NUM%2==0)
	  {
	   echo "<h2>".$NUM. " is even number </h2>";
	  }
	  else 
	   {
	    echo "<h2>".$NUM. " is Odd number </h2>";
	   }
	}
 
 ?>