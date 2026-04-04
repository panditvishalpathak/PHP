<?php
$array = array(
      array(
            'id'=>2001,
            'first_name'=>'vishal',
            'last_name'=>'pathak',
      ),
      array(
            'id'=>2002,
            'first_name'=>'veerendra',
            'last_name'=>'pathak',
      ),
      array(
            'id'=>'2003',
            'first_name'=>'sumit',
            'last_name'=>'pathak'
      )
      
      );
      $newArray=array_column($array,'first_name');

      echo"<pre>";
      print_r($newArray);
      echo"</pre>";

?>