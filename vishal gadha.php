<?php
$x=100;
$y=200;
if(is_int($x)&& is_int($y))
{
    $sum=$x+$y;
    echo"sum=".$sum;
}
else
{
    echo"both numbern must be integer";
}
?>