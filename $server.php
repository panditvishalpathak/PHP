<!DOCTYPE html>
<html lang="en">
<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Document</title>
</head>
<body>
      <form action="<?php echo $_SERVER['PHP_SELF']?>" method="post">
            Name:<input type="text" name="Name"/>
            <br/>
            <br/>
            Age:<input type="text" name="age"/>
            <br/>
            <br/>
            <input type="submit" name="save"/>
            
      </form>
      <?php
      if(isset($_post['save'])){
            echo $_Post['Name']."<br>";
            echo $_post['age']."<br>";
      }
      ?>
</body>
</html>