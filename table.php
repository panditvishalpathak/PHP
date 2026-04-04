<!DOCTYPE html>
<html lang="en">
<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Document</title>
</head>
<?php
@$tab=$_GET['tab'];
$i=1;
do{
      $t=$tab*$i;
      echo$t."<br>";
      $i++;
}
while($i<11);
?>
<body>
      <form>
            Enter your table  
            <input type="text" name="tab"><br/>
            <input type="submit" value="Table">
      </form>
      
</body>
</html>