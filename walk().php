<?php
$fruits = array(
      "a"=>"lemon",
      "b"=>"orange",
      "c"=>"banana",
      "d"=>"apple"
);
array_walk($fruits,"myfunction");
function myfuncton($value,$key){
      echo"$key:$value";
}
?>