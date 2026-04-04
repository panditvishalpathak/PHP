<?php
$a= array(
      "bill"=>10,
      "joe"=>20,
      "peter"=>30
);

$newArray = array_change_key_case($a,CASE_LOWER);
echo"<pre>";
print_r($newArray);
echo"</pre>";
?>